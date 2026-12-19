//go:build integration

package event_test

import (
	"context"
	"encoding/json"
	"strings"
	"sync"
	"testing"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

// A deduplication id is opt-in value deduplication (owner ruling 2026-12-19):
// one that says more than the id is checked against the events stored in the
// last event.DefaultDeduplicationWindow, inside the insert's transaction and under an
// advisory lock per id; one that is empty or restates the id is not checked.

func dedupType() string {
	return "evdedup:" + strings.ToLower(tsid.GenerateUntyped()) + ":order:shipped"
}

func dedupEvent(typ, dedup string, at time.Time) event.Event {
	e := event.New(typ, "test://dedup", "", json.RawMessage(`{"n":1}`))
	e.DeduplicationID = dedup
	e.CreatedAt = at.UTC().Truncate(time.Microsecond)
	return *e
}

// storedDedupKey is the lookup key of the stored event id: its deduplication
// id in its scope (its application and client).
func storedDedupKey(t *testing.T, id string) event.DeduplicationKey {
	t.Helper()
	var k event.DeduplicationKey
	require.NoError(t, testpg.Pool(t).QueryRow(context.Background(),
		`SELECT split_part(type, ':', 1), COALESCE(client_id, ''), COALESCE(deduplication_id, '') FROM msg_events WHERE id = $1`, id).
		Scan(&k.Application, &k.ClientID, &k.ID))
	return k
}

func countDedup(t *testing.T, dedup string) int {
	t.Helper()
	var n int
	require.NoError(t, testpg.Pool(t).QueryRow(context.Background(),
		`SELECT count(*) FROM msg_events WHERE deduplication_id = $1`, dedup).Scan(&n))
	return n
}

// Within the window a repeated deduplication id is one event; after it (the
// stored one older than the window) the event is stored again.
func TestValueDedup_Window(t *testing.T) {
	ctx := context.Background()
	repo := event.NewRepository(testpg.Pool(t))
	typ := dedupType()
	now := time.Now().UTC()

	inside := "order-shipped:" + tsid.GenerateUntyped()
	res, err := repo.Ingest(ctx, []event.Event{dedupEvent(typ, inside, now.Add(-time.Hour))})
	require.NoError(t, err)
	require.Equal(t, 1, res.Inserted)
	res, err = repo.Ingest(ctx, []event.Event{dedupEvent(typ, inside, now)})
	require.NoError(t, err)
	assert.Zero(t, res.Inserted, "repeated within the window: dropped")
	assert.Equal(t, []error{nil}, res.Refused, "a dropped duplicate is not refused")
	assert.Equal(t, 1, countDedup(t, inside))

	after := "order-shipped:" + tsid.GenerateUntyped()
	res, err = repo.Ingest(ctx, []event.Event{dedupEvent(typ, after, now.Add(-event.DefaultDeduplicationWindow-time.Hour))})
	require.NoError(t, err)
	require.Equal(t, 1, res.Inserted)
	res, err = repo.Ingest(ctx, []event.Event{dedupEvent(typ, after, now)})
	require.NoError(t, err)
	assert.Equal(t, 1, res.Inserted, "the stored one is older than the window: stored again")
	assert.Equal(t, 2, countDedup(t, after))
}

// A deduplication id equal to the event's id, or {type}-{id}, is not checked:
// the event is stored even though an earlier event already carries that
// deduplication id (which a checked one would have been dropped for).
func TestValueDedup_RestatingTheIDIsNotChecked(t *testing.T) {
	ctx := context.Background()
	repo := event.NewRepository(testpg.Pool(t))
	typ := dedupType()
	now := time.Now().UTC()
	for _, form := range []func(e event.Event) string{
		func(e event.Event) string { return e.ID },
		func(e event.Event) string { return e.Type + "-" + e.ID },
	} {
		self := dedupEvent(typ, "", now)
		self.DeduplicationID = form(self)
		// Another event (another id) under the same deduplication id: for it
		// the id says nothing, so it is checked, and stored first.
		other := dedupEvent(typ, self.DeduplicationID, now.Add(-time.Minute))
		res, err := repo.Ingest(ctx, []event.Event{other})
		require.NoError(t, err)
		require.Equal(t, 1, res.Inserted)

		res, err = repo.Ingest(ctx, []event.Event{self})
		require.NoError(t, err)
		assert.Equal(t, 1, res.Inserted, "%q restates the id: not checked", self.DeduplicationID)
		assert.Equal(t, 2, countDedup(t, self.DeduplicationID))

		// And a checked one with it is dropped, as the stored rows show it
		// would have been.
		third := dedupEvent(typ, self.DeduplicationID, now.Add(time.Minute))
		res, err = repo.Ingest(ctx, []event.Event{third})
		require.NoError(t, err)
		assert.Zero(t, res.Inserted)
	}
}

// Within one batch the earlier event with a deduplication id wins.
func TestValueDedup_EarlierInTheBatchWins(t *testing.T) {
	ctx := context.Background()
	repo := event.NewRepository(testpg.Pool(t))
	typ := dedupType()
	now := time.Now().UTC()
	key := "import:" + tsid.GenerateUntyped()
	first := dedupEvent(typ, key, now)
	second := dedupEvent(typ, key, now.Add(time.Millisecond))
	plain := dedupEvent(typ, "", now)
	res, err := repo.Ingest(ctx, []event.Event{first, second, plain})
	require.NoError(t, err)
	assert.Equal(t, 2, res.Inserted)
	var kept string
	require.NoError(t, testpg.Pool(t).QueryRow(ctx, `SELECT id FROM msg_events WHERE deduplication_id = $1`, key).Scan(&kept))
	assert.Equal(t, first.ID, kept)
	var dedup *string
	require.NoError(t, testpg.Pool(t).QueryRow(ctx, `SELECT deduplication_id FROM msg_events WHERE id = $1`, plain.ID).Scan(&dedup))
	assert.Nil(t, dedup, "no deduplication id is stored as NULL")
}

// Two requests with the same deduplication id at once store it once: the
// second waits on the first's advisory lock, then sees its row. Run with a
// barrier, many times.
func TestValueDedup_ConcurrentRequestsStoreOnce(t *testing.T) {
	ctx := context.Background()
	repo := event.NewRepository(testpg.Pool(t))
	typ := dedupType()
	for range 10 {
		key := "webhook:" + tsid.GenerateUntyped()
		start := make(chan struct{}) // closed to release both requests
		var wg sync.WaitGroup
		errs := make([]error, 2)
		for i := range 2 {
			wg.Go(func() {
				<-start
				_, errs[i] = repo.Ingest(ctx, []event.Event{dedupEvent(typ, key, time.Now().Add(time.Duration(i)*time.Millisecond))})
			})
		}
		close(start)
		wg.Wait()
		require.NoError(t, errs[0])
		require.NoError(t, errs[1])
		assert.Equal(t, 1, countDedup(t, key))
	}
}

// The race, made certain: a request inserts and holds its transaction open; a
// second request with the same deduplication id must wait for it rather than
// insert past it, and once the first commits it stores nothing.
func TestValueDedup_SecondRequestWaitsForTheFirst(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	repo := event.NewRepository(pool)
	typ := dedupType()
	key := "webhook:" + tsid.GenerateUntyped()
	now := time.Now().UTC()

	tx1, err := pool.Begin(ctx)
	require.NoError(t, err)
	defer func() { _ = tx1.Rollback(ctx) }()
	p1, err := repo.PrepareIngest(ctx, []event.Event{dedupEvent(typ, key, now)})
	require.NoError(t, err)
	r1, err := p1.Insert(ctx, tx1)
	require.NoError(t, err)
	require.Equal(t, 1, r1.Inserted)

	done := make(chan event.IngestResult, 1) // written once by the second request
	failed := make(chan error, 1)
	go func() {
		var res event.IngestResult
		err := pgx.BeginFunc(ctx, pool, func(tx2 pgx.Tx) error {
			p2, err := repo.PrepareIngest(ctx, []event.Event{dedupEvent(typ, key, now.Add(time.Millisecond))})
			if err != nil {
				return err
			}
			res, err = p2.Insert(ctx, tx2)
			return err
		})
		if err != nil {
			failed <- err
			return
		}
		done <- res
	}()
	select {
	case res := <-done:
		t.Fatalf("the second request did not wait for the first: inserted %d", res.Inserted)
	case err := <-failed:
		t.Fatal(err)
	case <-time.After(500 * time.Millisecond): // still waiting on the lock, as it must
	}
	require.NoError(t, tx1.Commit(ctx))
	select {
	case res := <-done:
		assert.Zero(t, res.Inserted, "after the first committed, the second sees its row")
	case err := <-failed:
		t.Fatal(err)
	case <-time.After(10 * time.Second):
		t.Fatal("the second request never finished")
	}
	assert.Equal(t, 1, countDedup(t, key))
}

// The check is scoped to the event's client and application (the first
// segment of its type): the same deduplication id from two clients is two
// events, from two applications of one client two events, and from the same
// client and application one.
func TestValueDedup_ScopedToClientAndApplication(t *testing.T) {
	ctx := context.Background()
	repo := event.NewRepository(testpg.Pool(t))
	now := time.Now().UTC()
	app := strings.ToLower(tsid.GenerateUntyped())
	typ, otherApp := "evscope"+app+":sales:order:shipped", "evscope"+app+"x:sales:order:shipped"
	c1, c2 := "clt_"+tsid.GenerateUntyped(), "clt_"+tsid.GenerateUntyped()
	with := func(typ string, client *string, at time.Time, key string) event.Event {
		e := dedupEvent(typ, key, at)
		e.ClientID = client
		return e
	}
	first := func(k string) event.Event { return with(typ, &c1, now, k) }
	later := func(typ string, client *string) func(string) event.Event {
		return func(k string) event.Event { return with(typ, client, now.Add(time.Millisecond), k) }
	}
	for _, tc := range []struct {
		name       string
		first, sec func(key string) event.Event
		want       int
	}{
		{name: "two clients", first: first, sec: later(typ, &c2), want: 2},
		{name: "a client and none", first: first, sec: later(typ, nil), want: 2},
		{name: "two applications of one client", first: first, sec: later(otherApp, &c1), want: 2},
		{name: "one client and application, another aggregate", first: first, sec: later(strings.Replace(typ, ":order:", ":invoice:", 1), &c1), want: 1},
		{
			name:  "no client, one application",
			first: func(k string) event.Event { return with(typ, nil, now, k) },
			sec:   later(typ, nil), want: 1,
		},
	} {
		t.Run(tc.name, func(t *testing.T) {
			key := "order-shipped:" + tsid.GenerateUntyped()
			// In two requests, and in one batch.
			_, err := repo.Ingest(ctx, []event.Event{tc.first(key)})
			require.NoError(t, err)
			_, err = repo.Ingest(ctx, []event.Event{tc.sec(key)})
			require.NoError(t, err)
			assert.Equal(t, tc.want, countDedup(t, key), "two requests")

			key = "order-shipped:" + tsid.GenerateUntyped()
			_, err = repo.Ingest(ctx, []event.Event{tc.first(key), tc.sec(key)})
			require.NoError(t, err)
			assert.Equal(t, tc.want, countDedup(t, key), "one batch")
		})
	}

	// The lookups answer within the scope too.
	key := "order-shipped:" + tsid.GenerateUntyped()
	a, b := with(typ, &c1, now, key), with(typ, &c2, now.Add(time.Millisecond), key)
	_, err := repo.Ingest(ctx, []event.Event{a, b})
	require.NoError(t, err)
	ka, _ := a.DeduplicationKey()
	kb, _ := b.DeduplicationKey()
	ids, err := repo.IDsByDeduplicationID(ctx, []event.DeduplicationKey{ka, kb})
	require.NoError(t, err)
	assert.Equal(t, map[event.DeduplicationKey]string{ka: a.ID, kb: b.ID}, ids)
	found, err := repo.FindByDeduplicationID(ctx, kb)
	require.NoError(t, err)
	require.NotNil(t, found)
	assert.Equal(t, b.ID, found.ID)
}

// The unique (deduplication_id, created_at) index is not scoped: an event it
// drops for another client's event at the same instant is created at its
// arrival time, never lost; one of its own scope is a duplicate.
func TestValueDedup_SameInstantAnotherScopeIsCreated(t *testing.T) {
	ctx := context.Background()
	repo := event.NewRepository(testpg.Pool(t))
	typ := dedupType()
	at := time.Now().UTC().Add(-time.Minute).Truncate(time.Microsecond)
	c1, c2 := "clt_"+tsid.GenerateUntyped(), "clt_"+tsid.GenerateUntyped()
	key := "order-shipped:" + tsid.GenerateUntyped()
	a, b, c := dedupEvent(typ, key, at), dedupEvent(typ, key, at), dedupEvent(typ, key, at)
	a.ClientID, b.ClientID, c.ClientID = &c1, &c2, &c1

	p, err := repo.PrepareIngest(ctx, []event.Event{a})
	require.NoError(t, err)
	res, err := p.Insert(ctx, testpg.Pool(t))
	require.NoError(t, err)
	_, err = p.CreateCollided(ctx, res)
	require.NoError(t, err)

	p, err = repo.PrepareIngest(ctx, []event.Event{b, c})
	require.NoError(t, err)
	res, err = p.Insert(ctx, testpg.Pool(t))
	require.NoError(t, err)
	res, err = p.CreateCollided(ctx, res)
	require.NoError(t, err)
	assert.Equal(t, 1, res.Inserted, "the other client's is created; the same client's is a duplicate")
	var bAt time.Time
	require.NoError(t, testpg.Pool(t).QueryRow(ctx, `SELECT created_at FROM msg_events WHERE id = $1`, b.ID).Scan(&bAt))
	assert.True(t, bAt.After(at), "at its arrival time")
	assert.Equal(t, 2, countDedup(t, key))
}

// The window is the deployment's (LOGRES_EVENT_DEDUPLICATION_WINDOW, given to
// the repository at start): with two minutes, a repeat inside it is dropped,
// and one whose stored event is older is stored again; the lookups keep to it
// too (plus their hour of slack).
func TestValueDedup_ConfiguredWindow(t *testing.T) {
	ctx := context.Background()
	repo := event.NewRepository(testpg.Pool(t)).UseDeduplicationWindow(2 * time.Minute)
	require.Equal(t, 2*time.Minute, repo.DeduplicationWindow())
	typ := dedupType()
	now := time.Now().UTC()

	inside := "import:" + tsid.GenerateUntyped()
	_, err := repo.Ingest(ctx, []event.Event{dedupEvent(typ, inside, now.Add(-time.Minute))})
	require.NoError(t, err)
	res, err := repo.Ingest(ctx, []event.Event{dedupEvent(typ, inside, now)})
	require.NoError(t, err)
	assert.Zero(t, res.Inserted, "a repeat inside two minutes is dropped")

	older := "import:" + tsid.GenerateUntyped()
	_, err = repo.Ingest(ctx, []event.Event{dedupEvent(typ, older, now.Add(-5*time.Minute))})
	require.NoError(t, err)
	res, err = repo.Ingest(ctx, []event.Event{dedupEvent(typ, older, now)})
	require.NoError(t, err)
	assert.Equal(t, 1, res.Inserted, "the stored one is older than two minutes: stored again")
	assert.Equal(t, 2, countDedup(t, older))

	// The default window would have dropped it.
	again := "import:" + tsid.GenerateUntyped()
	def := event.NewRepository(testpg.Pool(t))
	assert.Equal(t, event.DefaultDeduplicationWindow, def.DeduplicationWindow())
	_, err = def.Ingest(ctx, []event.Event{dedupEvent(typ, again, now.Add(-5*time.Minute))})
	require.NoError(t, err)
	res, err = def.Ingest(ctx, []event.Event{dedupEvent(typ, again, now)})
	require.NoError(t, err)
	assert.Zero(t, res.Inserted)
}
