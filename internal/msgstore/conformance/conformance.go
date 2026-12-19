// Package conformance provides a backend-agnostic behavioural test suite that
// every msgstore.Store implementation (pgstore, local file engine, object-store
// engine) must pass. Keeping this suite build-tag-free lets unit tests run it
// against the pure-Go engine while integration tests run the exact same
// assertions against embedded PostgreSQL.
package conformance

import (
	"context"
	"encoding/json"
	"errors"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/tsid"
)

// Factory creates a clean Store for a single subtest. Implementations backed
// by a shared database may return a store pointing at an isolated schema/table
// reset or unique test namespace; each subtest uses fresh TSIDs and unique
// groups/types so subtests can safely share a clean DB as well.
type Factory func(t *testing.T) *msgstore.Store

// RunAll executes both the EventStore and DispatchStore conformance suites.
func RunAll(t *testing.T, newStore Factory) {
	t.Helper()
	t.Run("EventStore", func(t *testing.T) { RunEventStore(t, newStore) })
	t.Run("DispatchStore", func(t *testing.T) { RunDispatchStore(t, newStore) })
}

// RunEventStore runs the EventStore behavioural suite.
func RunEventStore(t *testing.T, newStore Factory) {
	t.Helper()
	t.Run("IngestAndFindRawScoped", func(t *testing.T) { testEventIngestAndFindRawScoped(t, newStore) })
	t.Run("IngestDeduplication", func(t *testing.T) { testEventIngestDeduplication(t, newStore) })
	t.Run("ScanRange", func(t *testing.T) { testEventScanRange(t, newStore) })
	t.Run("Health", func(t *testing.T) { testEventHealth(t, newStore) })
}

// RunDispatchStore runs the DispatchStore behavioural suite.
func RunDispatchStore(t *testing.T, newStore Factory) {
	t.Helper()
	t.Run("CreateAndRead", func(t *testing.T) { testJobCreateAndRead(t, newStore) })
	t.Run("ClaimPendingAndOrder", func(t *testing.T) { testJobClaimPendingAndOrder(t, newStore) })
	t.Run("MarkQueuedOptimistic", func(t *testing.T) { testJobMarkQueuedOptimistic(t, newStore) })
	t.Run("DeliveryClaimAndReclaim", func(t *testing.T) { testJobDeliveryClaimAndReclaim(t, newStore) })
	t.Run("DeliveryOutcomesAndAttempts", func(t *testing.T) { testJobDeliveryOutcomesAndAttempts(t, newStore) })
	t.Run("AwaitNotBefore", func(t *testing.T) { testJobAwaitNotBefore(t, newStore) })
	t.Run("GroupHoldersAndHeldBefore", func(t *testing.T) { testJobGroupHoldersAndHeldBefore(t, newStore) })
	t.Run("RecoveryAndSettled", func(t *testing.T) { testJobRecoveryAndSettled(t, newStore) })
	t.Run("OperatorActions", func(t *testing.T) { testJobOperatorActions(t, newStore) })
	t.Run("Health", func(t *testing.T) { testJobHealth(t, newStore) })
}

// ── EventStore tests ─────────────────────────────────────────────────────

func testEventIngestAndFindRawScoped(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	clientA := "clt_" + tsid.GenerateUntyped()
	clientB := "clt_" + tsid.GenerateUntyped()
	grp := "grp-" + tsid.GenerateUntyped()
	corr := "cor-" + tsid.GenerateUntyped()

	evA := event.Event{
		ID:              tsid.GenerateUntyped(),
		SpecVersion:     "1.0",
		Type:            "orders:sales:order:created",
		Source:          "orders-service",
		Subject:         "order-1",
		Time:            now,
		Data:            json.RawMessage(`{"amount":42}`),
		Context:         []event.ContextEntry{{Key: "orderId", Value: "ORD-1"}},
		DeduplicationID: "dedup-" + tsid.GenerateUntyped(),
		ClientID:        &clientA,
		MessageGroup:    &grp,
		CorrelationID:   &corr,
		CreatedAt:       now,
	}
	evB := event.Event{
		ID:              tsid.GenerateUntyped(),
		SpecVersion:     "1.0",
		Type:            "orders:sales:order:created",
		Source:          "orders-service",
		Subject:         "order-2",
		Time:            now,
		Data:            json.RawMessage(`{"amount":99}`),
		DeduplicationID: "dedup-" + tsid.GenerateUntyped(),
		ClientID:        &clientB,
		CreatedAt:       now,
	}
	evPlatform := event.Event{
		ID:              tsid.GenerateUntyped(),
		SpecVersion:     "1.0",
		Type:            "platform:admin:client:updated",
		Source:          "platform",
		Subject:         "client-x",
		Time:            now,
		Data:            json.RawMessage(`{"ok":true}`),
		DeduplicationID: "dedup-" + tsid.GenerateUntyped(),
		CreatedAt:       now,
	}
	evAppShared := event.Event{
		ID:              tsid.GenerateUntyped(),
		SpecVersion:     "1.0",
		Type:            "orders:sales:catalog:published",
		Source:          "orders-service",
		Subject:         "cat-1",
		Time:            now,
		Data:            json.RawMessage(`{"v":1}`),
		DeduplicationID: "dedup-" + tsid.GenerateUntyped(),
		CreatedAt:       now,
	}

	res, err := st.Events.Ingest(ctx, []event.Event{evA, evB, evPlatform, evAppShared})
	require.NoError(t, err)
	assert.Equal(t, 4, res.Inserted)

	got, err := st.Events.FindRawByID(ctx, evA.ID)
	require.NoError(t, err)
	require.NotNil(t, got)
	assert.Equal(t, evA.ID, got.ID)
	assert.Equal(t, evA.Type, got.Type)
	assert.Equal(t, evA.Subject, got.Subject)
	assert.JSONEq(t, `{"amount":42}`, string(got.Data))
	require.Len(t, got.Context, 1)
	assert.Equal(t, "orderId", got.Context[0].Key)
	assert.Equal(t, "ORD-1", got.Context[0].Value)

	// Missing returns (nil, nil).
	missing, err := st.Events.FindRawByID(ctx, "0000000000000")
	require.NoError(t, err)
	assert.Nil(t, missing)

	// Tenant scoping: clientA sees own event and non-platform client-less event,
	// never clientB or client-less platform:* event.
	scopeA := []string{clientA}
	gotA, err := st.Events.FindRawByIDScoped(ctx, evA.ID, &scopeA)
	require.NoError(t, err)
	assert.NotNil(t, gotA)

	gotB, err := st.Events.FindRawByIDScoped(ctx, evB.ID, &scopeA)
	require.NoError(t, err)
	assert.Nil(t, gotB, "cross-tenant event must not be visible")

	gotPlat, err := st.Events.FindRawByIDScoped(ctx, evPlatform.ID, &scopeA)
	require.NoError(t, err)
	assert.Nil(t, gotPlat, "client-less platform event must not be visible to tenant scope")

	gotShared, err := st.Events.FindRawByIDScoped(ctx, evAppShared.ID, &scopeA)
	require.NoError(t, err)
	assert.NotNil(t, gotShared, "client-less app event must be visible to tenant scope")
}

func testEventIngestDeduplication(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	dupKey := "dedup-" + tsid.GenerateUntyped()
	uniqKey := "dedup-" + tsid.GenerateUntyped()

	first := event.Event{
		ID:              tsid.GenerateUntyped(),
		SpecVersion:     "1.0",
		Type:            "conf:dedup:item:created",
		Source:          "test",
		Subject:         "first",
		Time:            now,
		Data:            json.RawMessage(`{"n":1}`),
		DeduplicationID: dupKey,
		CreatedAt:       now,
	}
	intraDup := first
	intraDup.ID = tsid.GenerateUntyped()
	intraDup.Subject = "intra-dup"

	second := event.Event{
		ID:              tsid.GenerateUntyped(),
		SpecVersion:     "1.0",
		Type:            "conf:dedup:item:created",
		Source:          "test",
		Subject:         "second",
		Time:            now,
		Data:            json.RawMessage(`{"n":2}`),
		DeduplicationID: uniqKey,
		CreatedAt:       now,
	}

	res, err := st.Events.Ingest(ctx, []event.Event{first, intraDup, second})
	require.NoError(t, err)
	assert.Equal(t, 2, res.Inserted, "first occurrence wins within a batch")

	// Cross-batch retry with same dedup key is dropped.
	retry := first
	retry.ID = tsid.GenerateUntyped()
	retry.CreatedAt = now.Add(time.Second)
	res2, err := st.Events.Ingest(ctx, []event.Event{retry})
	require.NoError(t, err)
	assert.Equal(t, 0, res2.Inserted)

	// The check is scoped to the event's client and application: the same
	// deduplication id from another client, or from another application, is
	// another event.
	otherClient := "clt_" + tsid.GenerateUntyped()
	fromClient := retry
	fromClient.ID = tsid.GenerateUntyped()
	fromClient.ClientID = &otherClient
	fromApp := retry
	fromApp.ID = tsid.GenerateUntyped()
	fromApp.Type = "confother:dedup:item:created"
	res3, err := st.Events.Ingest(ctx, []event.Event{fromClient, fromApp})
	require.NoError(t, err)
	assert.Equal(t, 2, res3.Inserted, "another client or application: another event")

	dupScope, _ := first.DeduplicationKey()
	uniqScope, _ := second.DeduplicationKey()
	clientScope, _ := fromClient.DeduplicationKey()
	found, err := st.Events.FindByDeduplicationID(ctx, dupScope)
	require.NoError(t, err)
	require.NotNil(t, found)
	assert.Equal(t, first.ID, found.ID)
	found, err = st.Events.FindByDeduplicationID(ctx, clientScope)
	require.NoError(t, err)
	require.NotNil(t, found)
	assert.Equal(t, fromClient.ID, found.ID)

	missing := event.DeduplicationKey{Application: "conf", ID: "nonexistent-" + tsid.GenerateUntyped()}
	idMap, err := st.Events.IDsByDeduplicationID(ctx, []event.DeduplicationKey{dupScope, uniqScope, clientScope, missing})
	require.NoError(t, err)
	assert.Equal(t, map[event.DeduplicationKey]string{
		dupScope:    first.ID,
		uniqScope:   second.ID,
		clientScope: fromClient.ID,
	}, idMap)
}

func testEventScanRange(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	base := time.Now().UTC().Truncate(time.Second).Add(-10 * time.Second)
	client := "clt_" + tsid.GenerateUntyped()
	otherClient := "clt_" + tsid.GenerateUntyped()
	typA := "conf:scan:" + tsid.GenerateUntyped() + ":a"
	typB := "conf:scan:" + tsid.GenerateUntyped() + ":b"

	// Create 4 events: 2 at the same timestamp (broken by ID), 1 later, 1 wrong client.
	// Prefix with unique TSID fragment so repeated runs on a shared DB never collide.
	prefix := tsid.GenerateUntyped()[:9]
	id1 := prefix + "0001"
	id2 := prefix + "0002"
	id3 := prefix + "0003"
	id4 := prefix + "0004"

	evts := []event.Event{
		{ID: id2, SpecVersion: "1.0", Type: typA, Source: "s", Time: base, Data: json.RawMessage(`{}`), DeduplicationID: "d-" + id2, ClientID: &client, CreatedAt: base},
		{ID: id1, SpecVersion: "1.0", Type: typA, Source: "s", Time: base, Data: json.RawMessage(`{}`), DeduplicationID: "d-" + id1, ClientID: &client, CreatedAt: base},
		{ID: id3, SpecVersion: "1.0", Type: typB, Source: "s", Time: base.Add(2 * time.Second), Data: json.RawMessage(`{}`), DeduplicationID: "d-" + id3, ClientID: &client, CreatedAt: base.Add(2 * time.Second)},
		{ID: id4, SpecVersion: "1.0", Type: typA, Source: "s", Time: base.Add(time.Second), Data: json.RawMessage(`{}`), DeduplicationID: "d-" + id4, ClientID: &otherClient, CreatedAt: base.Add(time.Second)},
	}
	res, err := st.Events.Ingest(ctx, evts)
	require.NoError(t, err)
	require.Equal(t, 4, res.Inserted)

	var got []string
	err = st.Events.ScanRange(ctx, msgstore.ScanFilter{
		From:       base,
		To:         base.Add(3 * time.Second),
		ClientID:   &client,
		EventTypes: []string{typA, typB},
	}, func(e event.Event) error {
		got = append(got, e.ID)
		return nil
	})
	require.NoError(t, err)
	assert.Equal(t, []string{id1, id2, id3}, got, "must order ascending by (created_at, id) and honour filters")

	// Callback error stops scan immediately and propagates.
	stopErr := errors.New("stop scan")
	var count int
	err = st.Events.ScanRange(ctx, msgstore.ScanFilter{
		From:       base,
		To:         base.Add(3 * time.Second),
		ClientID:   &client,
		EventTypes: []string{typA, typB},
	}, func(event.Event) error {
		count++
		return stopErr
	})
	assert.ErrorIs(t, err, stopErr)
	assert.Equal(t, 1, count)
}

func testEventHealth(t *testing.T, newStore Factory) {
	st := newStore(t)
	h := st.Events.Health(context.Background())
	assert.Equal(t, msgstore.HealthUp, h.Status)
}

// ── DispatchStore tests ──────────────────────────────────────────────────

func newTestJob(id string, mode common.DispatchMode, group *string, seq int32, createdAt time.Time) dispatchjob.DispatchJob {
	payload := `{"hello":"world"}`
	return dispatchjob.DispatchJob{
		ID:                 id,
		Kind:               dispatchjob.KindEvent,
		Code:               "conf:orders:created",
		TargetURL:          "https://example.invalid/webhook",
		Protocol:           dispatchjob.ProtocolHTTPWebhook,
		Payload:            &payload,
		PayloadContentType: "application/json",
		Mode:               mode,
		MessageGroup:       group,
		Sequence:           seq,
		TimeoutSeconds:     30,
		MaxRetries:         3,
		RetryStrategy:      dispatchjob.RetryExponentialBackoff,
		Status:             common.DispatchPending,
		CreatedAt:          createdAt.UTC(),
	}
}

func testJobCreateAndRead(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	grp := "grp-" + tsid.GenerateUntyped()
	j1 := newTestJob(tsid.GenerateUntyped(), common.DispatchBlockOnError, &grp, 10, now)
	j2 := newTestJob(tsid.GenerateUntyped(), common.DispatchNextOnError, &grp, 20, now.Add(time.Millisecond))

	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j1, j2})
	require.NoError(t, err)
	require.Len(t, rows, 2)
	assert.Equal(t, string(common.DispatchPending), rows[0].Status)

	// Re-inserting same (id, created_at) is a no-op.
	dupRows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j1})
	require.NoError(t, err)
	assert.Empty(t, dupRows)

	// CreateFanOut creates PENDING jobs as well.
	foID := tsid.GenerateUntyped()
	subID := "sub_" + tsid.GenerateUntyped()
	foRows, err := st.Jobs.CreateFanOut(ctx, []dispatchjob.FanOutJob{{
		ID:             foID,
		Code:           "conf:fanout:test",
		Source:         "test",
		EventID:        tsid.GenerateUntyped(),
		TargetURL:      "https://example.invalid/hook",
		Payload:        `{"x":1}`,
		SubscriptionID: subID,
		Mode:           string(common.DispatchImmediate),
		MessageGroup:   &grp,
		Sequence:       30,
		TimeoutSeconds: 30,
		MaxRetries:     3,
		IdempotencyKey: "ik-" + foID,
		CreatedAt:      now.Add(2 * time.Millisecond),
	}})
	require.NoError(t, err)
	require.Len(t, foRows, 1)

	got, err := st.Jobs.FindByID(ctx, j1.ID)
	require.NoError(t, err)
	require.NotNil(t, got)
	assert.Equal(t, j1.ID, got.ID)
	assert.Equal(t, common.DispatchPending, got.Status)
	require.NotNil(t, got.Payload)
	assert.Equal(t, `{"hello":"world"}`, *got.Payload)

	batch, err := st.Jobs.FindByIDs(ctx, []string{j2.ID, j1.ID, "missing000000"})
	require.NoError(t, err)
	require.Len(t, batch, 2)
	// FindByIDs returns in ascending ID order.
	assert.Less(t, batch[0].ID, batch[1].ID)

	count, oldest, err := st.Jobs.PendingBacklog(ctx)
	require.NoError(t, err)
	assert.GreaterOrEqual(t, count, int64(3))
	assert.GreaterOrEqual(t, oldest, time.Duration(0))
}

func testJobClaimPendingAndOrder(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	grpA := "000-grpA-" + tsid.GenerateUntyped()
	grpB := "000-grpB-" + tsid.GenerateUntyped()
	heldSub := "sub_" + tsid.GenerateUntyped()
	heldConn := "con_" + tsid.GenerateUntyped()
	heldPool := "pol_" + tsid.GenerateUntyped()

	jA2 := newTestJob(tsid.GenerateUntyped(), common.DispatchBlockOnError, &grpA, 20, now)
	jA1 := newTestJob(tsid.GenerateUntyped(), common.DispatchBlockOnError, &grpA, 10, now.Add(time.Second))
	jFuture := newTestJob(tsid.GenerateUntyped(), common.DispatchBlockOnError, &grpA, 5, now)
	future := now.Add(10 * time.Minute)
	jFuture.ScheduledFor = &future

	jHeldSub := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, &grpB, 1, now)
	jHeldSub.SubscriptionID = &heldSub

	jHeldConn := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, &grpB, 2, now)
	jHeldConn.ConnectionID = &heldConn

	jHeldPool := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, &grpB, 3, now)
	jHeldPool.DispatchPoolID = &heldPool

	jInFlight := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, &grpA, 15, now)

	_, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{
		jA2, jA1, jFuture, jHeldSub, jHeldConn, jHeldPool, jInFlight,
	})
	require.NoError(t, err)

	claimed, err := st.Jobs.ClaimPending(ctx, msgstore.ClaimRequest{
		Limit:     100,
		HeldSubs:  []string{heldSub},
		HeldConns: []string{heldConn},
		HeldPools: []string{heldPool},
		InFlight:  []string{jInFlight.ID},
	})
	require.NoError(t, err)

	var seenA []string
	seenExcluded := false
	for _, c := range claimed {
		switch c.ID {
		case jA1.ID, jA2.ID:
			seenA = append(seenA, c.ID)
		case jFuture.ID, jHeldSub.ID, jHeldConn.ID, jHeldPool.ID, jInFlight.ID:
			seenExcluded = true
		}
	}
	assert.False(t, seenExcluded, "future, held-sub, held-conn, held-pool, and in-flight jobs must not be claimed")
	assert.Equal(t, []string{jA1.ID, jA2.ID}, seenA, "within a group, lower sequence must precede higher sequence")
}

func testJobMarkQueuedOptimistic(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	j := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)
	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j})
	require.NoError(t, err)
	require.Len(t, rows, 1)

	// Stale UpdatedAt is refused.
	moved, err := st.Jobs.MarkQueued(ctx, []msgstore.ClaimVersion{{
		ID:        j.ID,
		CreatedAt: rows[0].CreatedAt,
		UpdatedAt: rows[0].UpdatedAt.Add(-time.Second),
	}})
	require.NoError(t, err)
	assert.Equal(t, int64(0), moved)

	// Matching UpdatedAt succeeds.
	moved, err = st.Jobs.MarkQueued(ctx, []msgstore.ClaimVersion{{
		ID:        j.ID,
		CreatedAt: rows[0].CreatedAt,
		UpdatedAt: rows[0].UpdatedAt,
	}})
	require.NoError(t, err)
	assert.Equal(t, int64(1), moved)

	got, err := st.Jobs.FindByID(ctx, j.ID)
	require.NoError(t, err)
	assert.Equal(t, common.DispatchQueued, got.Status)
}

func testJobDeliveryClaimAndReclaim(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	j := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)
	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j})
	require.NoError(t, err)

	won, err := st.Jobs.ClaimForDelivery(ctx, j.ID, rows[0].CreatedAt)
	require.NoError(t, err)
	assert.True(t, won)

	// Second concurrent claim loses.
	won2, err := st.Jobs.ClaimForDelivery(ctx, j.ID, rows[0].CreatedAt)
	require.NoError(t, err)
	assert.False(t, won2)

	// Reclaim refused while claim is fresh (claimedBefore in the past).
	took, err := st.Jobs.ReclaimStaleDelivery(ctx, j.ID, rows[0].CreatedAt, time.Now().UTC().Add(-time.Minute))
	require.NoError(t, err)
	assert.False(t, took)

	// Reclaim succeeds once claimedBefore is past the claim instant.
	took, err = st.Jobs.ReclaimStaleDelivery(ctx, j.ID, rows[0].CreatedAt, time.Now().UTC().Add(time.Minute))
	require.NoError(t, err)
	assert.True(t, took)
}

func testJobDeliveryOutcomesAndAttempts(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	j := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)
	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j})
	require.NoError(t, err)
	ca := rows[0].CreatedAt

	// Claim → Retry with attempt: bumps attempt_count to 1 and records attempt.
	ok, err := st.Jobs.ClaimForDelivery(ctx, j.ID, ca)
	require.NoError(t, err)
	require.True(t, ok)

	att1 := dispatchjob.NewAttempt(1)
	code503 := 503
	body503 := "service unavailable"
	att1.CompleteFailure("503", dispatchjob.ErrorHTTPError, &code503, &body503)
	errMsg := "upstream 503"
	ok, err = st.Jobs.Retry(ctx, j.ID, ca, now.Add(5*time.Second), &errMsg, att1)
	require.NoError(t, err)
	assert.True(t, ok)

	got, err := st.Jobs.FindByID(ctx, j.ID)
	require.NoError(t, err)
	assert.Equal(t, common.DispatchPending, got.Status)
	assert.Equal(t, int32(1), got.AttemptCount)

	// Claim → Defer with attempt: does NOT bump attempt_count.
	ok, err = st.Jobs.ClaimForDelivery(ctx, j.ID, ca)
	require.NoError(t, err)
	require.True(t, ok)
	attDefer := dispatchjob.NewAttempt(2)
	code429 := 429
	attDefer.CompleteFailure("rate limited", "", &code429, nil)
	ok, err = st.Jobs.Defer(ctx, j.ID, ca, now.Add(10*time.Second), attDefer)
	require.NoError(t, err)
	assert.True(t, ok)

	got, err = st.Jobs.FindByID(ctx, j.ID)
	require.NoError(t, err)
	assert.Equal(t, int32(1), got.AttemptCount, "Defer must not spend retry budget")

	// Claim → Complete with attempt: bumps attempt_count to 2, status COMPLETED.
	ok, err = st.Jobs.ClaimForDelivery(ctx, j.ID, ca)
	require.NoError(t, err)
	require.True(t, ok)
	attOK := dispatchjob.NewAttempt(2)
	okBody := "ok"
	attOK.CompleteSuccess(200, &okBody)
	ok, err = st.Jobs.Complete(ctx, j.ID, ca, 12, attOK)
	require.NoError(t, err)
	assert.True(t, ok)

	got, err = st.Jobs.FindByID(ctx, j.ID)
	require.NoError(t, err)
	assert.Equal(t, common.DispatchCompleted, got.Status)
	assert.Equal(t, int32(2), got.AttemptCount)

	attempts, err := st.Jobs.AttemptsByJob(ctx, j.ID)
	require.NoError(t, err)
	assert.Len(t, attempts, 3)

	// Late Fail / Complete / Retry on a COMPLETED job is refused.
	ok, err = st.Jobs.Fail(ctx, j.ID, ca, &errMsg, 1, nil)
	require.NoError(t, err)
	assert.False(t, ok)

	// Expire and FailUndelivered do NOT bump attempt_count.
	jExp := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)
	jUnd := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)
	rows2, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{jExp, jUnd})
	require.NoError(t, err)

	ok, err = st.Jobs.Expire(ctx, jExp.ID, rows2[0].CreatedAt, "expired")
	require.NoError(t, err)
	assert.True(t, ok)
	gotExp, err := st.Jobs.FindByID(ctx, jExp.ID)
	require.NoError(t, err)
	assert.Equal(t, common.DispatchExpired, gotExp.Status)
	assert.Equal(t, int32(0), gotExp.AttemptCount)

	ok, err = st.Jobs.FailUndelivered(ctx, jUnd.ID, rows2[1].CreatedAt, "PAYLOAD_MISSING")
	require.NoError(t, err)
	assert.True(t, ok)
	gotUnd, err := st.Jobs.FindByID(ctx, jUnd.ID)
	require.NoError(t, err)
	assert.Equal(t, common.DispatchFailed, gotUnd.Status)
	assert.Equal(t, int32(0), gotUnd.AttemptCount)
}

func testJobAwaitNotBefore(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	j := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)
	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j})
	require.NoError(t, err)

	// Must NOT touch PENDING job (would break optimistic MarkQueued).
	ok, err := st.Jobs.AwaitNotBefore(ctx, j.ID, rows[0].CreatedAt)
	require.NoError(t, err)
	assert.False(t, ok)

	moved, err := st.Jobs.MarkQueued(ctx, []msgstore.ClaimVersion{{
		ID: j.ID, CreatedAt: rows[0].CreatedAt, UpdatedAt: rows[0].UpdatedAt,
	}})
	require.NoError(t, err)
	require.Equal(t, int64(1), moved)

	// Succeeds on QUEUED job.
	ok, err = st.Jobs.AwaitNotBefore(ctx, j.ID, rows[0].CreatedAt)
	require.NoError(t, err)
	assert.True(t, ok)
}

func testJobGroupHoldersAndHeldBefore(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	grpFailed := "grp-fail-" + tsid.GenerateUntyped()
	grpBackoff := "grp-back-" + tsid.GenerateUntyped()

	// Group 1: j1 FAILED at seq 10, j2 PENDING at seq 20.
	j1 := newTestJob(tsid.GenerateUntyped(), common.DispatchBlockOnError, &grpFailed, 10, now)
	j2 := newTestJob(tsid.GenerateUntyped(), common.DispatchBlockOnError, &grpFailed, 20, now.Add(time.Second))

	// Group 2: j3 PENDING backed-off (future scheduled_for) at seq 10, j4 PENDING due at seq 20.
	j3 := newTestJob(tsid.GenerateUntyped(), common.DispatchBlockOnError, &grpBackoff, 10, now)
	future := now.Add(5 * time.Minute)
	j3.ScheduledFor = &future
	j4 := newTestJob(tsid.GenerateUntyped(), common.DispatchBlockOnError, &grpBackoff, 20, now.Add(time.Second))

	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j1, j2, j3, j4})
	require.NoError(t, err)
	require.Len(t, rows, 4)

	errMsg := "terminal"
	ok, err := st.Jobs.Fail(ctx, j1.ID, rows[0].CreatedAt, &errMsg, 5, nil)
	require.NoError(t, err)
	require.True(t, ok)

	pos2 := msgstore.JobPosition{Sequence: 20, CreatedAt: rows[1].CreatedAt, ID: j2.ID}
	pos3 := msgstore.JobPosition{Sequence: 10, CreatedAt: rows[2].CreatedAt, ID: j3.ID}
	pos4 := msgstore.JobPosition{Sequence: 20, CreatedAt: rows[3].CreatedAt, ID: j4.ID}

	held, err := st.Jobs.GroupHeldBefore(ctx, grpFailed, pos2)
	require.NoError(t, err)
	assert.True(t, held, "later sibling must be held by earlier FAILED job")

	held, err = st.Jobs.GroupHeldBefore(ctx, grpBackoff, pos4)
	require.NoError(t, err)
	assert.True(t, held, "later sibling must be held by earlier backed-off PENDING job")

	held, err = st.Jobs.GroupHeldBefore(ctx, grpBackoff, pos3)
	require.NoError(t, err)
	assert.False(t, held, "backed-off job must NOT hold itself")

	holders, err := st.Jobs.GroupHolders(ctx, map[string]msgstore.JobPosition{
		grpFailed:  pos2,
		grpBackoff: pos4,
	})
	require.NoError(t, err)
	require.Contains(t, holders, grpFailed)
	assert.Equal(t, j1.ID, holders[grpFailed].ID)
	require.Contains(t, holders, grpBackoff)
	assert.Equal(t, j3.ID, holders[grpBackoff].ID)
}

func testJobRecoveryAndSettled(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	grp := "grp-rec-" + tsid.GenerateUntyped()

	jHead := newTestJob(tsid.GenerateUntyped(), common.DispatchBlockOnError, &grp, 10, now)
	jStranded := newTestJob(tsid.GenerateUntyped(), common.DispatchBlockOnError, &grp, 20, now.Add(time.Millisecond))
	jSettle := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)
	jStaleQ := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)
	jStaleP := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)

	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{jHead, jStranded, jSettle, jStaleQ, jStaleP})
	require.NoError(t, err)
	require.Len(t, rows, 5)

	// Fail head, queue stranded sibling.
	errMsg := "boom"
	ok, err := st.Jobs.Fail(ctx, jHead.ID, rows[0].CreatedAt, &errMsg, 1, nil)
	require.NoError(t, err)
	require.True(t, ok)

	_, err = st.Jobs.MarkQueued(ctx, []msgstore.ClaimVersion{
		{ID: jStranded.ID, CreatedAt: rows[1].CreatedAt, UpdatedAt: rows[1].UpdatedAt},
		{ID: jSettle.ID, CreatedAt: rows[2].CreatedAt, UpdatedAt: rows[2].UpdatedAt},
		{ID: jStaleQ.ID, CreatedAt: rows[3].CreatedAt, UpdatedAt: rows[3].UpdatedAt},
	})
	require.NoError(t, err)

	ok, err = st.Jobs.ClaimForDelivery(ctx, jStaleP.ID, rows[4].CreatedAt)
	require.NoError(t, err)
	require.True(t, ok)

	// SweepStranded resets jStranded back to PENDING.
	swept, err := st.Jobs.SweepStranded(ctx, time.Now().UTC().Add(-time.Minute), "reaper")
	require.NoError(t, err)
	assert.Contains(t, swept, jStranded.ID)

	// SettleAcked resets jSettle back to PENDING.
	settled, err := st.Jobs.SettleAcked(ctx, []string{jSettle.ID}, "router acked")
	require.NoError(t, err)
	assert.Equal(t, []string{jSettle.ID}, settled)

	// RecoverStaleQueued & RecoverStaleProcessing with a future cutoff recover jStaleQ & jStaleP.
	futureCutoff := time.Now().UTC().Add(time.Minute)
	nq, err := st.Jobs.RecoverStaleQueued(ctx, futureCutoff)
	require.NoError(t, err)
	assert.GreaterOrEqual(t, nq, int64(1))

	np, err := st.Jobs.RecoverStaleProcessing(ctx, futureCutoff)
	require.NoError(t, err)
	assert.GreaterOrEqual(t, np, int64(1))

	gotQ, err := st.Jobs.FindByID(ctx, jStaleQ.ID)
	require.NoError(t, err)
	assert.Equal(t, common.DispatchPending, gotQ.Status)

	gotP, err := st.Jobs.FindByID(ctx, jStaleP.ID)
	require.NoError(t, err)
	assert.Equal(t, common.DispatchPending, gotP.Status)
}

func testJobOperatorActions(t *testing.T, newStore Factory) {
	ctx := context.Background()
	st := newStore(t)

	now := time.Now().UTC().Truncate(time.Millisecond)
	j1 := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)
	j2 := newTestJob(tsid.GenerateUntyped(), common.DispatchImmediate, nil, 1, now)
	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j1, j2})
	require.NoError(t, err)

	// EditPayload on PENDING succeeds and updates payload.
	ct := "application/json"
	ok, err := st.Jobs.EditPayload(ctx, j1.ID, rows[0].CreatedAt, msgstore.PayloadEdit{
		Inline:      `{"edited":true}`,
		ContentType: &ct,
	}, nil)
	require.NoError(t, err)
	assert.True(t, ok)

	got1, err := st.Jobs.FindByID(ctx, j1.ID)
	require.NoError(t, err)
	require.NotNil(t, got1.Payload)
	assert.Equal(t, `{"edited":true}`, *got1.Payload)

	// Fail j1 → OperatorComplete moves FAILED -> COMPLETED.
	errMsg := "failed"
	ok, err = st.Jobs.Fail(ctx, j1.ID, rows[0].CreatedAt, &errMsg, 1, nil)
	require.NoError(t, err)
	require.True(t, ok)

	ok, err = st.Jobs.OperatorComplete(ctx, j1.ID, rows[0].CreatedAt, nil)
	require.NoError(t, err)
	assert.True(t, ok)

	// Ordinary Requeue refuses COMPLETED; Redrive moves COMPLETED -> PENDING and resets attempts.
	ok, err = st.Jobs.Requeue(ctx, j1.ID, rows[0].CreatedAt, nil)
	require.NoError(t, err)
	assert.False(t, ok)

	got1, err = st.Jobs.FindByID(ctx, j1.ID)
	require.NoError(t, err)
	ok, err = st.Jobs.Redrive(ctx, *got1, nil)
	require.NoError(t, err)
	assert.True(t, ok)

	got1, err = st.Jobs.FindByID(ctx, j1.ID)
	require.NoError(t, err)
	assert.Equal(t, common.DispatchPending, got1.Status)
	assert.Equal(t, int32(0), got1.AttemptCount)

	// Claim j2 (PROCESSING): Requeue refuses, RequeueInFlight succeeds, OperatorCancel cancels.
	ok, err = st.Jobs.ClaimForDelivery(ctx, j2.ID, rows[1].CreatedAt)
	require.NoError(t, err)
	require.True(t, ok)

	ok, err = st.Jobs.Requeue(ctx, j2.ID, rows[1].CreatedAt, nil)
	require.NoError(t, err)
	assert.False(t, ok)

	ok, err = st.Jobs.RequeueInFlight(ctx, j2.ID, rows[1].CreatedAt, nil)
	require.NoError(t, err)
	assert.True(t, ok)

	ok, err = st.Jobs.OperatorCancel(ctx, j2.ID, rows[1].CreatedAt, nil)
	require.NoError(t, err)
	assert.True(t, ok)

	got2, err := st.Jobs.FindByID(ctx, j2.ID)
	require.NoError(t, err)
	assert.Equal(t, common.DispatchCancelled, got2.Status)
}

func testJobHealth(t *testing.T, newStore Factory) {
	st := newStore(t)
	h := st.Jobs.Health(context.Background())
	assert.Equal(t, msgstore.HealthUp, h.Status)
}
