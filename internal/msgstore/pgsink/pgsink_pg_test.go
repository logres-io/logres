//go:build integration

package pgsink_test

import (
	"context"
	"encoding/json"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/msgstore/engine"
	"github.com/logres-io/logres/internal/msgstore/outboxrelay"
	"github.com/logres-io/logres/internal/msgstore/pgsink"
	"github.com/logres-io/logres/internal/msgstore/wal/local"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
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

func TestPgSinkCopyModeIdempotentAndUpserts(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	now := time.Now().UTC().Truncate(time.Microsecond)

	sink := pgsink.New(pool, pgsink.Options{
		CursorName:            "copy-test-" + tsid.GenerateUntyped(),
		RecordSuccessAttempts: true,
		UseCopy:               true,
	})

	const n = 32
	events := make([]event.Event, n)
	jobs := make([]dispatchjob.DispatchJob, n)
	attempts := make([]msgstore.JobAttempt, n)
	for i := range n {
		evID := tsid.GenerateUntyped()
		events[i] = event.Event{
			ID:              evID,
			SpecVersion:     "1.0",
			Type:            "orders:copy:created",
			Source:          "copy-test",
			Subject:         "ord:" + evID,
			Time:            now,
			Data:            []byte(`{"n":1}`),
			DeduplicationID: "copy-dedup-" + evID,
			CreatedAt:       now,
		}
		jID := tsid.GenerateUntyped()
		jobs[i] = dispatchjob.DispatchJob{
			ID:            jID,
			Kind:          dispatchjob.KindEvent,
			Code:          "orders:copy:created",
			TargetURL:     "https://example.invalid/hook",
			Protocol:      dispatchjob.ProtocolHTTPWebhook,
			Mode:          common.DispatchImmediate,
			Status:        common.DispatchPending,
			MaxRetries:    3,
			RetryStrategy: dispatchjob.RetryExponentialBackoff,
			CreatedAt:     now,
			UpdatedAt:     now,
		}
		att := dispatchjob.NewAttempt(1)
		body := "ok"
		att.CompleteSuccess(200, &body)
		attempts[i] = msgstore.JobAttempt{JobID: jID, Attempt: *att}
	}

	// First apply (PENDING jobs + events + attempts).
	require.NoError(t, sink.Apply(ctx, msgstore.ProjectionBatch{
		LSN:      10,
		Events:   events,
		Jobs:     jobs,
		Attempts: attempts,
	}))

	// Second apply updates all jobs to COMPLETED and replays events/attempts idempotently.
	completedAt := now.Add(time.Second)
	for i := range jobs {
		jobs[i].Status = common.DispatchCompleted
		jobs[i].AttemptCount = 1
		jobs[i].CompletedAt = &completedAt
		jobs[i].UpdatedAt = completedAt
	}
	require.NoError(t, sink.Apply(ctx, msgstore.ProjectionBatch{
		LSN:      20,
		Events:   events,
		Jobs:     jobs,
		Attempts: attempts,
	}))

	evIDs := make([]string, n)
	jobIDs := make([]string, n)
	for i := range n {
		evIDs[i] = events[i].ID
		jobIDs[i] = jobs[i].ID
	}
	var evCnt, compCnt, attCnt int
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_events_read WHERE id = ANY($1)`, evIDs).Scan(&evCnt))
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_dispatch_jobs_read WHERE id = ANY($1) AND status = 'COMPLETED'`, jobIDs).Scan(&compCnt))
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_dispatch_job_attempts WHERE dispatch_job_id = ANY($1)`, jobIDs).Scan(&attCnt))
	assert.Equal(t, n, evCnt)
	assert.Equal(t, n, compCnt)
	assert.Equal(t, n, attCnt)

	lsn, err := sink.LastProjectedLSN(ctx)
	require.NoError(t, err)
	assert.Equal(t, uint64(20), lsn)
}

func TestPGSinkPayloadsAuditEntityIDAndFullCutoverRoundTrip(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	now := time.Now().UTC().Truncate(time.Microsecond)

	// 1. Verify pgsink (both batch and COPY modes) inserts msg_payloads rows for
	//    StoredData / StoredPayload and writes EntityID into aud_logs.entity_id.
	for _, useCopy := range []bool{false, true} {
		sink := pgsink.New(pool, pgsink.Options{
			CursorName:            "payloads-" + tsid.GenerateUntyped(),
			RecordSuccessAttempts: true,
			UseCopy:               useCopy,
		})
		count := 1
		if useCopy {
			count = 18 // exceed copyThreshold=16
		}
		evts := make([]event.Event, count)
		jobs := make([]dispatchjob.DispatchJob, count)
		for i := range count {
			evID := tsid.GenerateUntyped()
			pID := tsid.GenerateUntyped()
			evPayload := `{"storedEvent":true}`
			evts[i] = event.Event{
				ID: evID, SpecVersion: "1.0", Type: "orders:payload:created",
				Source: "test", Subject: "s", Time: now, DeduplicationID: "p-" + evID,
				CreatedAt:  now,
				StoredData: &payloadstore.Stored{ID: pID, Data: &evPayload, Size: len(evPayload)},
			}
			jID := tsid.GenerateUntyped()
			jpID := tsid.GenerateUntyped()
			jPayload := `{"storedJob":true}`
			jobs[i] = dispatchjob.DispatchJob{
				ID: jID, Kind: dispatchjob.KindTask, Code: "orders:payload:job",
				TargetURL: "https://example.invalid", Protocol: dispatchjob.ProtocolHTTPWebhook,
				Mode: common.DispatchImmediate, Status: common.DispatchPending,
				MaxRetries: 3, RetryStrategy: dispatchjob.RetryExponentialBackoff,
				CreatedAt: now, UpdatedAt: now,
				StoredPayload: &payloadstore.Stored{ID: jpID, Data: &jPayload, Size: len(jPayload)},
			}
		}
		auditID := "aud_" + tsid.GenerateUntyped()
		targetJobID := jobs[0].ID
		domainEventID := tsid.GenerateUntyped()
		require.NoError(t, sink.Apply(ctx, msgstore.ProjectionBatch{
			LSN:    1,
			Events: evts,
			Jobs:   jobs,
			AuditIntents: []msgstore.OperatorAuditIntent{{
				AuditID:     auditID,
				EntityID:    targetJobID,
				EventID:     domainEventID,
				EventType:   "platform:dispatch-job:cancelled",
				Operation:   "CancelDispatchJob",
				PrincipalID: "prn_admin",
				OccurredAt:  now,
			}},
		}))

		// No dangling payload_id on msg_events_read: event.Repository.FindByID joins msg_payloads!
		evRepo := event.NewRepository(pool)
		gotEv, err := evRepo.FindByID(ctx, evts[0].ID)
		require.NoError(t, err)
		require.NotNil(t, gotEv)
		assert.JSONEq(t, `{"storedEvent":true}`, string(gotEv.Data))

		var jobPayloadData string
		require.NoError(t, pool.QueryRow(ctx,
			`SELECT data FROM msg_payloads WHERE id = $1 AND created_at = $2`,
			jobs[0].StoredPayload.ID, now).Scan(&jobPayloadData))
		assert.JSONEq(t, `{"storedJob":true}`, jobPayloadData)

		var entityID string
		require.NoError(t, pool.QueryRow(ctx,
			`SELECT entity_id FROM aud_logs WHERE id = $1`, auditID).Scan(&entityID))
		assert.Equal(t, targetJobID, entityID, "aud_logs.entity_id must store EntityID, not EventID")
	}

	// 2. Full cutover round-trip:
	//    Import from Postgres with msg_payloads -> Engine, then create FAILED,
	//    future PENDING, QUEUED, PROCESSING, and StoredPayload jobs in Engine
	//    and ExportLiveToPostgres into a clean check via dispatchjob.Repository!
	pgRepo := dispatchjob.NewRepository(pool)
	impPayloadID := tsid.GenerateUntyped()
	impJobID := tsid.GenerateUntyped()
	impData := []byte(`{"fromPostgresPayloadTable":1}`)
	_, err := pgRepo.Lifecycle().CreateBatch(ctx, []dispatchjob.DispatchJob{{
		ID: impJobID, Kind: dispatchjob.KindTask, Code: "cutover:payload:import",
		TargetURL: "https://example.invalid", Protocol: dispatchjob.ProtocolHTTPWebhook,
		Mode: common.DispatchImmediate, MaxRetries: 3, RetryStrategy: dispatchjob.RetryExponentialBackoff,
		CreatedAt:  now,
		NewPayload: &payloadstore.Row{ID: impPayloadID, CreatedAt: now, Data: impData, Size: len(impData)},
	}})
	require.NoError(t, err)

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

	_, err = msgstore.ImportLiveFromPostgres(ctx, pool, st.Jobs)
	require.NoError(t, err)
	importedJob, err := st.Jobs.FindByID(ctx, impJobID)
	require.NoError(t, err)
	require.NotNil(t, importedJob)
	require.NotNil(t, importedJob.StoredPayload, "ImportLiveFromPostgres must LEFT JOIN msg_payloads")
	assert.Equal(t, impPayloadID, importedJob.StoredPayload.ID)

	// Add future PENDING, QUEUED, PROCESSING, FAILED, and NewPayload jobs directly in Engine (not yet in PG).
	futureAt := now.Add(10 * time.Minute)
	grp := "export-grp-" + tsid.GenerateUntyped()
	expPayloadID := tsid.GenerateUntyped()
	expPayloadBytes := []byte(`{"exportedStoredPayload":true}`)
	jFuture := dispatchjob.DispatchJob{
		ID: tsid.GenerateUntyped(), Kind: dispatchjob.KindTask, Code: "cutover:future",
		TargetURL: "https://example.invalid", Protocol: dispatchjob.ProtocolHTTPWebhook,
		Mode: common.DispatchImmediate, ScheduledFor: &futureAt, CreatedAt: now,
		NewPayload: &payloadstore.Row{ID: expPayloadID, CreatedAt: now, Data: expPayloadBytes, Size: len(expPayloadBytes)},
	}
	jQueued := dispatchjob.DispatchJob{
		ID: tsid.GenerateUntyped(), Kind: dispatchjob.KindTask, Code: "cutover:queued",
		TargetURL: "https://example.invalid", Protocol: dispatchjob.ProtocolHTTPWebhook,
		Mode: common.DispatchImmediate, CreatedAt: now,
	}
	jProc := dispatchjob.DispatchJob{
		ID: tsid.GenerateUntyped(), Kind: dispatchjob.KindTask, Code: "cutover:proc",
		TargetURL: "https://example.invalid", Protocol: dispatchjob.ProtocolHTTPWebhook,
		Mode: common.DispatchImmediate, CreatedAt: now,
	}
	jFailed := dispatchjob.DispatchJob{
		ID: tsid.GenerateUntyped(), Kind: dispatchjob.KindEvent, Code: "cutover:failed",
		TargetURL: "https://example.invalid", Protocol: dispatchjob.ProtocolHTTPWebhook,
		Mode: common.DispatchBlockOnError, MessageGroup: &grp, Sequence: 10, CreatedAt: now,
	}
	cRows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{jFuture, jQueued, jProc, jFailed})
	require.NoError(t, err)
	_, err = st.Jobs.MarkQueued(ctx, []msgstore.ClaimVersion{{ID: jQueued.ID, CreatedAt: cRows[1].CreatedAt, UpdatedAt: cRows[1].UpdatedAt}})
	require.NoError(t, err)
	_, err = st.Jobs.ClaimForDelivery(ctx, jProc.ID, cRows[2].CreatedAt)
	require.NoError(t, err)
	failReason := "cutover-hold"
	_, err = st.Jobs.Fail(ctx, jFailed.ID, cRows[3].CreatedAt, &failReason, 8, nil)
	require.NoError(t, err)

	exported, err := msgstore.ExportLiveToPostgres(ctx, st.Jobs, pgRepo)
	require.NoError(t, err)
	assert.GreaterOrEqual(t, exported, 4)

	gotFuture, err := pgRepo.FindByID(ctx, jFuture.ID)
	require.NoError(t, err)
	require.NotNil(t, gotFuture)
	assert.Equal(t, common.DispatchPending, gotFuture.Status)
	require.NotNil(t, gotFuture.ScheduledFor)
	assert.True(t, gotFuture.ScheduledFor.Equal(futureAt))
	require.NotNil(t, gotFuture.Payload)
	assert.JSONEq(t, `{"exportedStoredPayload":true}`, *gotFuture.Payload)

	for _, resetID := range []string{jQueued.ID, jProc.ID} {
		got, ferr := pgRepo.FindByID(ctx, resetID)
		require.NoError(t, ferr)
		require.NotNil(t, got)
		assert.Equal(t, common.DispatchPending, got.Status, "exported QUEUED/PROCESSING job must reset to PENDING")
	}

	gotFailed, err := pgRepo.FindByID(ctx, jFailed.ID)
	require.NoError(t, err)
	require.NotNil(t, gotFailed)
	assert.Equal(t, common.DispatchFailed, gotFailed.Status, "exported FAILED job must retain FAILED status in Postgres")
}
