//go:build integration

package server

import (
	"bytes"
	"context"
	"encoding/base64"
	"encoding/json"
	"net/http"
	"net/http/httptest"
	"path/filepath"
	"strings"
	"sync/atomic"
	"testing"
	"time"

	"github.com/go-chi/chi/v5"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/ids"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/netguard"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/dispatch"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/scheduler"
	"github.com/flowcatalyst/flowcatalyst-go/internal/testpg"
	"github.com/flowcatalyst/flowcatalyst-go/internal/tsid"
)

type chanPublisher struct {
	ch chan scheduler.PublishItem
}

func (p *chanPublisher) Publish(_ context.Context, items []scheduler.PublishItem) ([]string, error) {
	for _, it := range items {
		p.ch <- it
	}
	return nil, nil
}

// TestMsgStoreLiveFileEndToEnd verifies the entire live platform loop under
// FC_MSG_STORE=file://<dir>:
//
//	POST /api/events -> file:// WAL -> in-process engine.FanOut ->
//	file:// DispatchStore -> Scheduler (claim + mark QUEUED) ->
//	POST /api/dispatch/process -> webhook delivery -> COMPLETED ->
//	coalesced pgsink -> msg_events_read / msg_dispatch_jobs_read / attempts
//
// while asserting that PostgreSQL write tables (msg_events, msg_dispatch_jobs)
// stay untouched (zero rows).
func TestMsgStoreLiveFileEndToEnd(t *testing.T) {
	t.Setenv("FLOWCATALYST_APP_KEY", base64.StdEncoding.EncodeToString([]byte("test-app-key-for-msgstore-e2e-32")))
	prevLoopback := netguard.Default.AllowLoopback
	netguard.Default.AllowLoopback = true
	t.Cleanup(func() { netguard.Default.AllowLoopback = prevLoopback })

	ctx, cancel := context.WithCancel(context.Background())
	defer cancel()

	pool := testpg.Pool(t)
	keyPath, err := EnsureSigningKeyFile(filepath.Join(t.TempDir(), "jwt.pem"))
	require.NoError(t, err)
	storeDir := t.TempDir()

	cfg := EnvCfg{
		JWTIssuer:              "https://platform.example.com",
		JWTSigningKeyPath:      keyPath,
		SessionTTLSecs:         3600,
		AccessTokenTTLSecs:     3600,
		RefreshTokenTTLSecs:    3600,
		FunctionsArtifactStore: "file://" + t.TempDir(),
		MsgStore: msgstore.Config{
			Store:                 "file://" + storeDir,
			ProjectionFlush:       20 * time.Millisecond,
			RecordSuccessAttempts: true,
		},
	}

	r := chi.NewRouter()
	handles, err := WirePlatform(r, pool, cfg, dispatch.Settings{})
	require.NoError(t, err)
	require.NotNil(t, handles.MsgStore)
	require.Equal(t, msgstore.KindFile, handles.MsgStore.Kind)
	require.NotNil(t, handles.MsgStoreBackground)
	t.Cleanup(func() { _ = handles.MsgStore.Close() })

	r.Get(MsgStoreHealthPath, msgStoreHealth(handles.MsgStore))

	// Run engine background loops (Projector, in-process FanOut, outboxrelay).
	bgDone := make(chan struct{})
	go func() {
		defer close(bgDone)
		handles.MsgStoreBackground(ctx)
	}()
	t.Cleanup(func() {
		cancel()
		<-bgDone
	})

	// Mint an anchor bearer token.
	repos := buildRepos(pool)
	authCfg := cfg
	authCfg.MsgStore = msgstore.Config{} // buildServices for token minting only
	svcs, err := buildServices(authCfg, pool, repos)
	require.NoError(t, err)
	t.Cleanup(func() {
		if svcs.msgStore != nil {
			_ = svcs.msgStore.Close()
		}
	})

	pid := ids.NewPrincipalID()
	roleName := "mslive:all-" + strings.ToLower(string(pid))
	_, err = pool.Exec(ctx, `INSERT INTO iam_principals (id, type, scope, name, active, email) VALUES ($1, 'USER', 'ANCHOR', 'MsgStore Live', TRUE, $2)`,
		pid, strings.ToLower(string(pid))+"@mslive.example.com")
	require.NoError(t, err)
	roleID := tsid.Generate(tsid.Role)
	_, err = pool.Exec(ctx, `INSERT INTO iam_roles (id, name, display_name) VALUES ($1, $2, 'MsgStore Live')`, roleID, roleName)
	require.NoError(t, err)
	_, err = pool.Exec(ctx, `INSERT INTO iam_role_permissions (role_id, permission) VALUES ($1, 'platform:*:*:*')`, roleID)
	require.NoError(t, err)
	_, err = pool.Exec(ctx, `INSERT INTO iam_principal_roles (principal_id, role_name, assignment_source) VALUES ($1, $2, 'TEST')`, pid, roleName)
	require.NoError(t, err)
	principal, err := repos.principalRepo.FindByID(ctx, pid)
	require.NoError(t, err)
	bearer, err := svcs.authSvc.GenerateAccessTokenWithScope(principal, []string{"platform:*:*:*"})
	require.NoError(t, err)

	srv := httptest.NewServer(r)
	t.Cleanup(srv.Close)

	// Start a target webhook server.
	var webhookHits atomic.Int32
	webhook := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		webhookHits.Add(1)
		w.Header().Set("Content-Type", "application/json")
		w.WriteHeader(http.StatusOK)
		_, _ = w.Write([]byte(`{"ack":true}`))
	}))
	t.Cleanup(webhook.Close)

	// Insert dispatch pool + active subscription matching orders:order:created.
	poolID := tsid.Generate(tsid.DispatchPool)
	_, err = pool.Exec(ctx,
		`INSERT INTO msg_dispatch_pools (id, code, name, rate_limit, concurrency, status)
		 VALUES ($1, 'DEFAULT', 'Default Pool', 1000, 10, 'ACTIVE')`, poolID)
	require.NoError(t, err)
	subID := tsid.Generate(tsid.Subscription)
	_, err = pool.Exec(ctx,
		`INSERT INTO msg_subscriptions (id, code, name, target, mode, status, dispatch_pool_id, max_retries, timeout_seconds, sequence, data_only)
		 VALUES ($1, 'orders-sub', 'Orders Sub', $2, 'IMMEDIATE', 'ACTIVE', $3, 3, 30, 99, FALSE)`,
		subID, webhook.URL, poolID)
	require.NoError(t, err)
	_, err = pool.Exec(ctx,
		`INSERT INTO msg_subscription_event_types (subscription_id, event_type_code, spec_version)
		 VALUES ($1, 'orders:order:created', '1.0')`, subID)
	require.NoError(t, err)

	// Start Scheduler wired to the file:// DispatchStore.
	secret, _, err := dispatchAuthSecrets()
	require.NoError(t, err)
	scfg := scheduler.DefaultConfig()
	scfg.PollInterval = 25 * time.Millisecond
	scfg.ProcessingEndpoint = srv.URL + "/api/dispatch/process"
	pub := &chanPublisher{ch: make(chan scheduler.PublishItem, 16)}
	sched := scheduler.New(scfg, pool, pub, secret)
	sched.UseDispatchStore(schedulerDispatchStoreAdapter{st: handles.MsgStore.Jobs})
	schedDone := make(chan struct{})
	go func() {
		defer close(schedDone)
		sched.Run(ctx)
	}()
	t.Cleanup(func() {
		cancel()
		<-schedDone
	})

	// 1. POST /api/events — lands in file:// WAL, never in Postgres msg_events.
	evBody := `{"eventType":"orders:order:created","source":"orders-svc","subject":"order:42","messageGroup":"ord-42","deduplicationId":"live-e2e-1","data":{"orderId":"42","total":199}}`
	req, err := http.NewRequestWithContext(ctx, http.MethodPost, srv.URL+"/api/events", strings.NewReader(evBody))
	require.NoError(t, err)
	req.Header.Set("Authorization", "Bearer "+bearer)
	req.Header.Set("Content-Type", "application/json")
	resp, err := http.DefaultClient.Do(req)
	require.NoError(t, err)
	defer resp.Body.Close()
	require.Equal(t, http.StatusCreated, resp.StatusCode)
	var createdEv struct {
		ID    string `json:"id"`
		Event struct {
			ID string `json:"id"`
		} `json:"event"`
	}
	require.NoError(t, json.NewDecoder(resp.Body).Decode(&createdEv))
	evID := createdEv.ID
	if evID == "" {
		evID = createdEv.Event.ID
	}
	require.NotEmpty(t, evID)

	// 2. Wait for in-process FanOut -> Scheduler -> published item.
	var item scheduler.PublishItem
	select {
	case item = <-pub.ch:
	case <-time.After(5 * time.Second):
		t.Fatal("timed out waiting for scheduler to claim & publish fanned-out job from file:// store")
	}
	require.NotEmpty(t, item.JobID)
	require.NotNil(t, item.Message.AuthToken)
	authToken := *item.Message.AuthToken
	require.NotEmpty(t, authToken)

	// Verify PostgreSQL write tables are untouched (0 rows in msg_events & msg_dispatch_jobs).
	var pgEvents, pgJobs int
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_events`).Scan(&pgEvents))
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_dispatch_jobs`).Scan(&pgJobs))
	assert.Equal(t, 0, pgEvents, "msg_events write table should remain empty in file:// mode")
	assert.Equal(t, 0, pgJobs, "msg_dispatch_jobs write table should remain empty in file:// mode")

	// 3. Deliver the job via POST /api/dispatch/process (just like the router mediator does).
	procPayload, err := json.Marshal(map[string]string{"messageId": item.JobID})
	require.NoError(t, err)
	procReq, err := http.NewRequestWithContext(ctx, http.MethodPost, srv.URL+"/api/dispatch/process", bytes.NewReader(procPayload))
	require.NoError(t, err)
	procReq.Header.Set("Authorization", "Bearer "+authToken)
	procReq.Header.Set("Content-Type", "application/json")
	procResp, err := http.DefaultClient.Do(procReq)
	require.NoError(t, err)
	defer procResp.Body.Close()
	require.Equal(t, http.StatusOK, procResp.StatusCode)
	var procBody struct {
		Ack bool `json:"ack"`
	}
	require.NoError(t, json.NewDecoder(procResp.Body).Decode(&procBody))
	assert.True(t, procBody.Ack)
	assert.Equal(t, int32(1), webhookHits.Load())

	// 4. Wait for coalesced pgsink to project event + COMPLETED job + attempt into Postgres read tables.
	require.Eventually(t, func() bool {
		var status string
		err := pool.QueryRow(ctx, `SELECT status FROM msg_dispatch_jobs_read WHERE id = $1`, item.JobID).Scan(&status)
		return err == nil && status == "COMPLETED"
	}, 5*time.Second, 25*time.Millisecond, "expected COMPLETED job in msg_dispatch_jobs_read")

	var evReadCount, attemptCount int
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_events_read WHERE id = $1`, evID).Scan(&evReadCount))
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_dispatch_job_attempts WHERE dispatch_job_id = $1`, item.JobID).Scan(&attemptCount))
	assert.Equal(t, 1, evReadCount)
	assert.Equal(t, 1, attemptCount)

	// 5. Verify HTTP read APIs serve the projected event and completed job cleanly.
	getEvReq, err := http.NewRequestWithContext(ctx, http.MethodGet, srv.URL+"/api/events/"+evID, nil)
	require.NoError(t, err)
	getEvReq.Header.Set("Authorization", "Bearer "+bearer)
	getEvResp, err := http.DefaultClient.Do(getEvReq)
	require.NoError(t, err)
	defer getEvResp.Body.Close()
	assert.Equal(t, http.StatusOK, getEvResp.StatusCode)

	getJobReq, err := http.NewRequestWithContext(ctx, http.MethodGet, srv.URL+"/api/dispatch-jobs/"+item.JobID, nil)
	require.NoError(t, err)
	getJobReq.Header.Set("Authorization", "Bearer "+bearer)
	getJobResp, err := http.DefaultClient.Do(getJobReq)
	require.NoError(t, err)
	defer getJobResp.Body.Close()
	assert.Equal(t, http.StatusOK, getJobResp.StatusCode)

	// 6. Control-plane UoW write: POST /api/clients -> platformsink outbox ->
	// outboxrelay -> file:// EventStore -> coalesced pgsink -> msg_events_read.
	clientReq, err := http.NewRequestWithContext(ctx, http.MethodPost, srv.URL+"/api/clients",
		strings.NewReader(`{"name":"Acme Live","identifier":"acme-live"}`))
	require.NoError(t, err)
	clientReq.Header.Set("Authorization", "Bearer "+bearer)
	clientReq.Header.Set("Content-Type", "application/json")
	clientResp, err := http.DefaultClient.Do(clientReq)
	require.NoError(t, err)
	defer clientResp.Body.Close()
	require.Equal(t, http.StatusCreated, clientResp.StatusCode)

	require.Eventually(t, func() bool {
		var cnt int
		err := pool.QueryRow(ctx,
			`SELECT count(*) FROM msg_events_read WHERE type LIKE 'platform:admin:client:%'`).Scan(&cnt)
		return err == nil && cnt >= 1
	}, 5*time.Second, 25*time.Millisecond, "expected control-plane event drained via outboxrelay into file:// store and projected to msg_events_read")

	// Still zero rows written to Postgres msg_events write table.
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_events`).Scan(&pgEvents))
	assert.Equal(t, 0, pgEvents)

	// 7. Verify GET /health/msg-store reports healthy file:// store with advancing LSN.
	hResp, err := http.Get(srv.URL + MsgStoreHealthPath)
	require.NoError(t, err)
	defer hResp.Body.Close()
	require.Equal(t, http.StatusOK, hResp.StatusCode)
	var health msgstore.StoreHealth
	require.NoError(t, json.NewDecoder(hResp.Body).Decode(&health))
	assert.Equal(t, msgstore.HealthUp, health.Status)
	assert.Equal(t, msgstore.KindFile, health.Kind)
	assert.Greater(t, health.LSN, uint64(0))
	assert.Greater(t, health.ProjectedLSN, uint64(0))
}
