//go:build integration

package mongo_test

import (
	"context"
	"fmt"
	"net/http"
	"net/http/httptest"
	"os"
	"slices"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"
	"go.mongodb.org/mongo-driver/v2/bson"
	"go.mongodb.org/mongo-driver/v2/event"
	mongodrv "go.mongodb.org/mongo-driver/v2/mongo"
	"go.mongodb.org/mongo-driver/v2/mongo/options"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/outbox"
	outboxmongo "github.com/logres-io/logres/internal/outbox/mongo"
)

// One poller's whole claim runs inside another's, at each step of it: no doc goes to both, and the
// group's later docs do not go out while its earlier ones are elsewhere.
func TestMongoAClaimInsideAnotherNeitherSharesNorOvertakes(t *testing.T) {
	for _, step := range []string{"distinct", "find", "update"} {
		t.Run("before "+step, func(t *testing.T) {
			repo, coll := collection(t)
			at := time.Now().Add(-time.Hour)
			for i := range 4 {
				insert(t, coll, fmt.Sprintf("r-%d", i+1), "EVENT", "g", at.Add(time.Duration(i)*time.Second), 0, 0, "")
			}
			insert(t, coll, "u-1", "EVENT", "", at.Add(time.Minute), 0, 0, "")

			var first []string
			var once sync.Once
			client, err := mongodrv.Connect(options.Client().ApplyURI(os.Getenv("FC_TEST_MONGO_URI")).
				SetMonitor(&event.CommandMonitor{Started: func(_ context.Context, e *event.CommandStartedEvent) {
					if e.CommandName == step {
						once.Do(func() { first = claim(t, repo, 2) })
					}
				}}))
			require.NoError(t, err)
			t.Cleanup(func() { _ = client.Disconnect(context.Background()) })
			second := claim(t, outboxmongo.New(client, coll.Database().Name()), 5)

			assert.Equal(t, []string{"r-1", "r-2"}, first)
			assert.Equal(t, []string{"u-1"}, second, "the group waits for its docs in progress")
			for _, id := range []string{"r-3", "r-4"} {
				assert.Equal(t, common.OutboxPending, statusOf(t, coll, id), id)
			}
			require.NoError(t, repo.MarkSuccess(t.Context(), first))
			assert.Equal(t, []string{"r-3", "r-4"}, claim(t, repo, 5), "then the rest, in order")
		})
	}
}

// Pollers claiming at once: every doc goes out once, and each group in its order.
func TestMongoConcurrentClaims(t *testing.T) {
	repo, coll := collection(t)
	at := time.Now().Add(-time.Hour)
	const groups, perGroup = 10, 20
	for i := range groups * perGroup {
		insert(t, coll, fmt.Sprintf("d-%03d", i), "EVENT", fmt.Sprintf("g%d", i%groups), at.Add(time.Duration(i)*time.Second), 0, 0, "")
	}
	var mu sync.Mutex
	sent := map[string][]string{}
	total := 0
	var wg sync.WaitGroup
	deadline := time.Now().Add(60 * time.Second)
	for range 4 {
		wg.Go(func() {
			for time.Now().Before(deadline) {
				items, err := repo.ClaimPending(context.Background(), 7, outbox.ClaimFilter{})
				if !assert.NoError(t, err) {
					return
				}
				mu.Lock()
				for _, it := range items {
					sent[*it.MessageGroup] = append(sent[*it.MessageGroup], it.ID)
				}
				total += len(items)
				done := total >= groups*perGroup
				mu.Unlock()
				if !assert.NoError(t, repo.MarkSuccess(context.Background(), ids(items))) || done {
					return
				}
			}
		})
	}
	wg.Wait()
	assert.Equal(t, groups*perGroup, total, "each doc once")
	for g, got := range sent {
		assert.True(t, slices.IsSorted(got), "%s went out as %v", g, got)
	}
}

// The document the Laravel SDK's MongoDB driver writes (MongoDriver::document, whose own test has the
// same one) is sent once and deleted.
func TestLaravelDocument(t *testing.T) {
	repo, coll := collection(t)
	_, err := coll.InsertOne(t.Context(), bson.D{
		{Key: "_id", Value: "0HZX1"},
		{Key: "id", Value: "0HZX1"},
		{Key: "type", Value: "EVENT"},
		{Key: "message_group", Value: "orders:1"},
		{Key: "payload", Value: `{"a":1}`},
		{Key: "status", Value: 0},
		{Key: "retry_count", Value: 0},
		{Key: "error_message", Value: nil},
		{Key: "created_at", Value: "2026-12-01T10:15:02.081Z"},
		{Key: "updated_at", Value: "2026-12-01T10:15:02.081Z"},
		{Key: "client_id", Value: "cli_1"},
		{Key: "payload_size", Value: 7},
		{Key: "headers", Value: nil},
	})
	require.NoError(t, err)

	items, err := repo.ClaimPending(t.Context(), 5, outbox.ClaimFilter{})
	require.NoError(t, err)
	require.Len(t, items, 1)
	assert.Equal(t, "0HZX1", items[0].ID)
	assert.Equal(t, "orders:1", *items[0].MessageGroup)
	assert.True(t, time.Date(2026, 12, 1, 10, 15, 2, 81e6, time.UTC).Equal(items[0].CreatedAt))
	require.NoError(t, repo.Release(t.Context(), ids(items)))

	var calls atomic.Int32
	platform := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		calls.Add(1)
		w.Header().Set("Content-Type", "application/json")
		_, _ = w.Write([]byte(`{"results":[{"id":"0HZX1","status":"SUCCESS"}]}`))
	}))
	defer platform.Close()
	cfg := outbox.DefaultConfig()
	cfg.PlatformURL = platform.URL
	cfg.PollInterval = 20 * time.Millisecond
	ctx, cancel := context.WithCancel(t.Context())
	defer cancel()
	done := make(chan struct{})
	go func() { defer close(done); outbox.NewProcessor(cfg, repo).Run(ctx) }()
	require.Eventually(t, func() bool { _, there := find(t, coll, "0HZX1"); return !there }, 10*time.Second, 20*time.Millisecond)
	time.Sleep(200 * time.Millisecond)
	cancel()
	<-done
	assert.EqualValues(t, 1, calls.Load())
}
