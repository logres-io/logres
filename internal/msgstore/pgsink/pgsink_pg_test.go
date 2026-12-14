//go:build integration

package pgsink_test

import (
	"context"
	"encoding/json"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/common"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/engine"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/outboxrelay"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/pgsink"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/wal/local"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/dispatchjob"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/event"
	"github.com/flowcatalyst/flowcatalyst-go/internal/testpg"
	"github.com/flowcatalyst/flowcatalyst-go/internal/tsid"
)

func TestMain(m *testing.M) { testpg.RunMain(m) }

func TestPGSinkCoalescedProjectionsAndCrashCatchUp(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	dir := t.TempDir()

	w, err := local.Open(dir, local.Options{})
	require.NoError(t, err)

	cfg := msgstore.DefaultConfig()
	cfg.Store = "file://" + dir
	cfg.SyncInterval = 0
	eng, err := engine.Open(ctx, cfg, w)
	require.NoError(t, err)
	defer func() { _ = eng.Close() }()

	cursorName := "test-" + tsid.GenerateUntyped()
	sink := pgsink.New(pool, pgsink.Options{
		CursorName:            cursorName,
		RecordSuccessAttempts: true,
	})
	proj := engine.NewProjector(eng, sink, 50*time.Millisecond)
	eng.SetCommitObserver(proj.Observer())
	eng.SetProjectedLSNSource(proj.ProjectedLSN)

	st := eng.Store()
	now := time.Now().UTC().Truncate(time.Millisecond)
	clientID := "clt_" + tsid.GenerateUntyped()

	// 1) Ingest an event + run a full job lifecycle (PENDING -> QUEUED -> PROCESSING -> COMPLETED)
	//    BEFORE flushing the projector so all 4 states coalesce into 1 read-table write.
	evID := tsid.GenerateUntyped()
	res, err := st.Events.Ingest(ctx, []event.Event{{
		ID:              evID,
		SpecVersion:     "1.0",
		Type:            "billing:invoices:invoice:issued",
		Source:          "billing-svc",
		Subject:         "inv-1",
		Time:            now,
		Data:            json.RawMessage(`{"total":150}`),
		DeduplicationID: "dedup-" + evID,
		ClientID:        &clientID,
		CreatedAt:       now,
	}})
	require.NoError(t, err)
	require.Equal(t, 1, res.Inserted)

	jobID := tsid.GenerateUntyped()
	payload := `{"total":150}`
	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{{
		ID:                 jobID,
		Kind:               dispatchjob.KindEvent,
		Code:               "billing:invoices:invoice:issued",
		EventID:            &evID,
		ClientID:           &clientID,
		TargetURL:          "https://example.invalid/hook",
		Protocol:           dispatchjob.ProtocolHTTPWebhook,
		Payload:            &payload,
		PayloadContentType: "application/json",
		Mode:               common.DispatchImmediate,
		MaxRetries:         3,
		RetryStrategy:      dispatchjob.RetryExponentialBackoff,
		CreatedAt:          now,
	}})
	require.NoError(t, err)
	require.Len(t, rows, 1)

	_, err = st.Jobs.MarkQueued(ctx, []msgstore.ClaimVersion{{
		ID: jobID, CreatedAt: rows[0].CreatedAt, UpdatedAt: rows[0].UpdatedAt,
	}})
	require.NoError(t, err)

	ok, err := st.Jobs.ClaimForDelivery(ctx, jobID, rows[0].CreatedAt)
	require.NoError(t, err)
	require.True(t, ok)

	att := dispatchjob.NewAttempt(1)
	okBody := "accepted"
	att.CompleteSuccess(200, &okBody)
	ok, err = st.Jobs.Complete(ctx, jobID, rows[0].CreatedAt, 17, att)
	require.NoError(t, err)
	require.True(t, ok)

	// Flush projector once: coalesces all 4 job transitions into COMPLETED.
	require.NoError(t, proj.FlushNow(ctx))

	// Verify msg_events_read via the standard event.Repository!
	evRepo := event.NewRepository(pool)
	gotEv, err := evRepo.FindByID(ctx, evID)
	require.NoError(t, err)
	require.NotNil(t, gotEv)
	assert.Equal(t, "billing:invoices:invoice:issued", gotEv.Type)
	require.NotNil(t, gotEv.Application)
	assert.Equal(t, "billing", *gotEv.Application)

	// Verify msg_dispatch_jobs_read + msg_dispatch_job_attempts via standard dispatchjob.Repository!
	jobRepo := dispatchjob.NewRepository(pool)
	gotJobs, err := jobRepo.FindByEventID(ctx, evID)
	require.NoError(t, err)
	require.Len(t, gotJobs, 1)
	assert.Equal(t, common.DispatchCompleted, gotJobs[0].Status)
	assert.Equal(t, int32(1), gotJobs[0].AttemptCount)

	gotAtts, err := jobRepo.AttemptsByJob(ctx, jobID)
	require.NoError(t, err)
	require.Len(t, gotAtts, 1)
	assert.True(t, gotAtts[0].Success)

	// Verify cursor persisted and reported in Health().
	lastLSN, err := sink.LastProjectedLSN(ctx)
	require.NoError(t, err)
	assert.Equal(t, eng.LSN(), lastLSN)
	assert.Equal(t, lastLSN, eng.Health(ctx).ProjectedLSN)

	// 2) Simulate crash before projection flush with a D3 OperatorAuditIntent!
	//    Detach observer so the WAL commit is NOT pushed live; then CatchUp must recover it.
	eng.SetCommitObserver(nil)
	job2ID := tsid.GenerateUntyped()
	rows2, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{{
		ID:            job2ID,
		Kind:          dispatchjob.KindTask,
		Code:          "billing:invoices:retry",
		TargetURL:     "https://example.invalid/hook",
		Protocol:      dispatchjob.ProtocolHTTPWebhook,
		Mode:          common.DispatchImmediate,
		MaxRetries:    3,
		RetryStrategy: dispatchjob.RetryExponentialBackoff,
		CreatedAt:     now,
	}})
	require.NoError(t, err)

	auditID := "aud_" + tsid.GenerateUntyped()
	intent := &msgstore.OperatorAuditIntent{
		AuditID:     auditID,
		EventID:     job2ID,
		EventType:   "platform:dispatch-job:cancelled",
		Operation:   "CancelDispatchJob",
		PrincipalID: "prn_operator",
		PayloadJSON: []byte(`{"reason":"duplicate"}`),
		OccurredAt:  now,
	}
	ok, err = st.Jobs.OperatorCancel(ctx, job2ID, rows2[0].CreatedAt, intent)
	require.NoError(t, err)
	require.True(t, ok)

	// Fresh projector runs CatchUp from msg_store_cursors -> recovers job2 + aud_logs idempotently.
	proj2 := engine.NewProjector(eng, sink, 50*time.Millisecond)
	require.NoError(t, proj2.CatchUp(ctx))
	// Second CatchUp is strictly idempotent.
	require.NoError(t, proj2.CatchUp(ctx))

	var opName string
	err = pool.QueryRow(ctx, `SELECT operation FROM aud_logs WHERE id = $1`, auditID).Scan(&opName)
	require.NoError(t, err)
	assert.Equal(t, "CancelDispatchJob", opName)

	var job2Status string
	err = pool.QueryRow(ctx, `SELECT status FROM msg_dispatch_jobs_read WHERE id = $1`, job2ID).Scan(&job2Status)
	require.NoError(t, err)
	assert.Equal(t, string(common.DispatchCancelled), job2Status)
}

func TestOutboxRelayAndLiveCutover(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	dir := t.TempDir()

	w, err := local.Open(dir, local.Options{})
	require.NoError(t, err)
	cfg := msgstore.DefaultConfig()
	cfg.Store = "file://" + dir
	cfg.SyncInterval = 0
	eng, err := engine.Open(ctx, cfg, w)
	require.NoError(t, err)
	defer func() { _ = eng.Close() }()
	st := eng.Store()

	// 1) Write control-plane event inside a Postgres transaction to msg_platform_event_outbox.
	tx, err := pool.Begin(ctx)
	require.NoError(t, err)
	evID := tsid.GenerateUntyped()
	now := time.Now().UTC().Truncate(time.Millisecond)
	require.NoError(t, outboxrelay.WriteTx(ctx, tx, event.Event{
		ID:              evID,
		SpecVersion:     "1.0",
		Type:            "platform:admin:client:created",
		Source:          "platform",
		Subject:         "clt_1",
		Time:            now,
		Data:            json.RawMessage(`{"name":"Acme"}`),
		DeduplicationID: "outbox-" + evID,
		CreatedAt:       now,
	}))
	require.NoError(t, tx.Commit(ctx))

	relay := outboxrelay.New(pool, st.Events)
	drained, err := relay.Step(ctx)
	require.NoError(t, err)
	assert.Equal(t, 1, drained)

	gotEv, err := st.Events.FindRawByID(ctx, evID)
	require.NoError(t, err)
	require.NotNil(t, gotEv)
	assert.Equal(t, "platform:admin:client:created", gotEv.Type)

	// Outbox row deleted after commit.
	var remaining int
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_platform_event_outbox WHERE id = $1`, evID).Scan(&remaining))
	assert.Equal(t, 0, remaining)

	// 2) Live cutover: seed a PENDING job and a FAILED BLOCK_ON_ERROR job in Postgres,
	//    import them into the file engine, then export live pending back to Postgres.
	pgRepo := dispatchjob.NewRepository(pool)
	grp := "cutover-grp-" + tsid.GenerateUntyped()
	jFailID := tsid.GenerateUntyped()
	jPendID := tsid.GenerateUntyped()
	rows, err := pgRepo.Lifecycle().CreateBatch(ctx, []dispatchjob.DispatchJob{
		{
			ID: jFailID, Kind: dispatchjob.KindEvent, Code: "cut:test", TargetURL: "https://example.invalid",
			Protocol: dispatchjob.ProtocolHTTPWebhook, Mode: common.DispatchBlockOnError, MessageGroup: &grp,
			Sequence: 10, MaxRetries: 3, RetryStrategy: dispatchjob.RetryExponentialBackoff, CreatedAt: now,
		},
		{
			ID: jPendID, Kind: dispatchjob.KindEvent, Code: "cut:test", TargetURL: "https://example.invalid",
			Protocol: dispatchjob.ProtocolHTTPWebhook, Mode: common.DispatchBlockOnError, MessageGroup: &grp,
			Sequence: 20, MaxRetries: 3, RetryStrategy: dispatchjob.RetryExponentialBackoff, CreatedAt: now.Add(time.Millisecond),
		},
	})
	require.NoError(t, err)
	require.Len(t, rows, 2)
	errMsg := "upstream down"
	_, err = pgRepo.Lifecycle().Fail(ctx, jFailID, rows[0].CreatedAt, &errMsg, 10)
	require.NoError(t, err)

	stats, err := msgstore.ImportLiveFromPostgres(ctx, pool, st.Jobs)
	require.NoError(t, err)
	assert.GreaterOrEqual(t, stats.LiveImported, 1)
	assert.GreaterOrEqual(t, stats.FailedImported, 1)

	// Verify BLOCK_ON_ERROR hold transferred intact into the file engine!
	held, err := st.Jobs.GroupHeldBefore(ctx, grp, msgstore.JobPosition{
		Sequence: 20, CreatedAt: rows[1].CreatedAt, ID: jPendID,
	})
	require.NoError(t, err)
	assert.True(t, held, "FAILED head imported from Postgres must continue holding BLOCK_ON_ERROR group")

	// Export live pending jobs back to Postgres (idempotent on existing rows).
	_, err = msgstore.ExportLiveToPostgres(ctx, st.Jobs, pgRepo)
	require.NoError(t, err)
}
