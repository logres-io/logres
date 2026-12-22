//go:build integration

package mongo_test

import (
	"context"
	"encoding/json"
	"fmt"
	"net/http"
	"net/http/httptest"
	"os"
	"slices"
	"sync"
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

// claim claims up to n docs and returns their ids in the order the claim gave them.
func claim(t *testing.T, repo *outboxmongo.Repository, n int) []string {
	t.Helper()
	items, err := repo.ClaimPending(t.Context(), n, outbox.ClaimFilter{})
	require.NoError(t, err)
	out := make([]string, len(items))
	for i, it := range items {
		out[i] = it.ID
	}
	return out
}

// statusOf is a doc's stored status; it fails the test if the doc is gone.
func statusOf(t *testing.T, coll *mongodrv.Collection, id string) common.OutboxStatus {
	t.Helper()
	s, ok := find(t, coll, id)
	require.True(t, ok, "%s is gone", id)
	return common.FromOutboxCode(s.Status)
}

// The claim takes the oldest docs first, whatever order they were written in or their group's name,
// by id within the same instant, and no more than asked for. A group's next docs wait for the ones
// in progress, then go in order. The same holds on a collection made before idx_pending_age, whose
// index would otherwise give the order whatever the claim asks for.
func TestMongoClaimTakesTheOldestFirst(t *testing.T) {
	t.Run("indexed", func(t *testing.T) {
		repo, coll := collection(t)
		claimTakesTheOldestFirst(t, repo, coll)
	})
	t.Run("no age index", func(t *testing.T) {
		repo, coll := collection(t)
		require.NoError(t, coll.Indexes().DropOne(t.Context(), "idx_pending_age"))
		claimTakesTheOldestFirst(t, repo, coll)
	})
}

func claimTakesTheOldestFirst(t *testing.T, repo *outboxmongo.Repository, coll *mongodrv.Collection) {
	t.Helper()
	at := time.Now().Add(-time.Hour)
	ms := func(n int) time.Time { return at.Add(time.Duration(n) * time.Millisecond) }
	insert(t, coll, "a-02", "PUSH", "aaa", ms(10), 0, 0, "") // the same instant as a-01, written first
	insert(t, coll, "a-01", "PUSH", "aaa", ms(10), 0, 0, "")
	insert(t, coll, "z-03", "PUSH", "zzz", ms(4), 0, 0, "")
	insert(t, coll, "z-02", "PUSH", "zzz", ms(2), 0, 0, "")
	insert(t, coll, "u-01", "PUSH", "", ms(1), 0, 0, "")
	insert(t, coll, "z-01", "PUSH", "zzz", ms(0), 0, 0, "")

	assert.Equal(t, outbox.ClaimOrderAge, repo.ClaimOrder())
	assert.Equal(t, []string{"z-01", "u-01", "z-02"}, claim(t, repo, 3), "the three oldest docs")
	for _, id := range []string{"z-01", "u-01", "z-02"} {
		assert.Equal(t, common.OutboxInProgress, statusOf(t, coll, id), id)
	}
	assert.Equal(t, common.OutboxPending, statusOf(t, coll, "z-03"), "past the limit")

	assert.Equal(t, []string{"a-01", "a-02"}, claim(t, repo, 10), "zzz waits for its docs in progress")
	require.NoError(t, repo.MarkSuccess(t.Context(), []string{"z-01", "z-02"}))
	assert.Equal(t, []string{"z-03"}, claim(t, repo, 10))
	assert.Empty(t, claim(t, repo, 10))
}

// The claim's own query walks idx_pending_age: with a standing backlog a sort in memory would read
// every pending doc for each claim. The command is taken off the wire, so it is the one the claim
// really sends.
func TestMongoClaimIsServedByTheAgeIndex(t *testing.T) {
	repo, coll := collection(t)
	require.NoError(t, repo.CreatePendingAgeIndex(t.Context()), "there already: nothing to do")
	at := time.Now().Add(-time.Hour)
	docs := make([]any, 3000)
	for i := range docs {
		created := at.Add(time.Duration(i) * time.Millisecond).UTC().Format("2006-01-02T15:04:05.000Z")
		docs[i] = bson.M{
			"id": fmt.Sprintf("p-%05d", i), "type": "EVENT", "message_group": fmt.Sprintf("g%d", i%400),
			"payload": "{}", "status": 0, "retry_count": 0, "created_at": created, "updated_at": created,
		}
	}
	_, err := coll.InsertMany(t.Context(), docs)
	require.NoError(t, err)

	var sent bson.Raw
	client, err := mongodrv.Connect(options.Client().ApplyURI(os.Getenv("FC_TEST_MONGO_URI")).
		SetMonitor(&event.CommandMonitor{Started: func(_ context.Context, e *event.CommandStartedEvent) {
			if e.CommandName == "find" && sent == nil { // the order check's comes after
				sent = slices.Clone(e.Command)
			}
		}}))
	require.NoError(t, err)
	defer func() { _ = client.Disconnect(context.Background()) }()
	require.Len(t, claim(t, outboxmongo.New(client, coll.Database().Name()), 50), 50)
	require.NotNil(t, sent)

	query := bson.D{}
	for _, key := range []string{"find", "filter", "sort", "limit"} {
		query = append(query, bson.E{Key: key, Value: sent.Lookup(key)})
	}
	var plan struct {
		QueryPlanner struct {
			WinningPlan bson.M `bson:"winningPlan"`
		} `bson:"queryPlanner"`
		ExecutionStats struct {
			Examined int `bson:"totalDocsExamined"`
		} `bson:"executionStats"`
	}
	require.NoError(t, coll.Database().RunCommand(t.Context(),
		bson.D{{Key: "explain", Value: query}, {Key: "verbosity", Value: "executionStats"}}).Decode(&plan))
	assert.Contains(t, fmt.Sprint(plan.QueryPlanner.WinningPlan), "idx_pending_age")
	assert.LessOrEqual(t, plan.ExecutionStats.Examined, 200, "a claim of 50 reads about 50 docs, not the backlog")
}

// Pollers that claim one after the other (the leader gate: this backend has no atomic claim) never
// get the same doc, nor a doc of a group another poller still has in progress, and between them
// they take every doc, each group in order.
func TestMongoPollersInTurnShareNothing(t *testing.T) {
	first, coll := collection(t)
	client, err := mongodrv.Connect(options.Client().ApplyURI(os.Getenv("FC_TEST_MONGO_URI")))
	require.NoError(t, err)
	defer func() { _ = client.Disconnect(context.Background()) }()
	pollers := []*outboxmongo.Repository{first, outboxmongo.New(client, coll.Database().Name())}

	at := time.Now().Add(-time.Hour)
	want := map[string][]string{}
	total := 0
	for i := range 60 {
		group := []string{"a", "b", "c", "d", ""}[i%5]
		id := fmt.Sprintf("r-%02d", i)
		insert(t, coll, id, "EVENT", group, at.Add(time.Duration(i)*time.Second), 0, 0, "")
		want[group] = append(want[group], id)
		total++
	}

	groupOf := func(it outbox.Item) string {
		if it.MessageGroup == nil {
			return ""
		}
		return *it.MessageGroup
	}
	got := map[string][]string{}
	taken := 0
	held := make([][]outbox.Item, len(pollers)) // what each poller has in progress
	for turn := 0; taken < total; turn++ {
		require.Less(t, turn, 10*total, "docs left unclaimed: %v", got)
		me := turn % len(pollers)
		done := make([]string, len(held[me]))
		for i, it := range held[me] {
			done[i] = it.ID
		}
		require.NoError(t, pollers[me].MarkSuccess(t.Context(), done))
		held[me], err = pollers[me].ClaimPending(t.Context(), 3, outbox.ClaimFilter{})
		require.NoError(t, err)
		for _, it := range held[me] {
			g := groupOf(it)
			got[g] = append(got[g], it.ID)
			taken++
			for _, other := range held[1-me] {
				require.NotEqual(t, other.ID, it.ID, "claimed by both")
				if g != "" {
					require.NotEqual(t, groupOf(other), g, "%s overtakes or joins %s, still in progress", it.ID, other.ID)
				}
			}
		}
	}
	assert.Equal(t, want, got, "every doc once, each group in the order written")
}

// What each outcome leaves behind, and that only the docs named are touched.
func TestMongoOutcomes(t *testing.T) {
	repo, coll := collection(t)
	at := time.Now().Add(-time.Hour)
	for i, id := range []string{"sent", "again", "refused", "putback", "other"} {
		insert(t, coll, id, "EVENT", "g-"+id, at.Add(time.Duration(i)*time.Second), 0, 2, "earlier")
	}
	require.Len(t, claim(t, repo, 10), 5)

	require.NoError(t, repo.MarkSuccess(t.Context(), []string{"sent"}))
	_, ok := find(t, coll, "sent")
	assert.False(t, ok, "a delivered doc is deleted")

	require.NoError(t, repo.MarkFailed(t.Context(), []string{"again"}, common.OutboxGatewayError, "503", true))
	s, _ := find(t, coll, "again")
	assert.Equal(t, stored{Status: 0, RetryCount: 3, ErrorMessage: "503"}, s, "a retryable failure is pending again")

	require.NoError(t, repo.MarkFailed(t.Context(), []string{"refused"}, common.OutboxBadRequest, "400", false))
	refused := stored{Status: common.OutboxBadRequest.Code(), RetryCount: 3, ErrorMessage: "400"}
	s, _ = find(t, coll, "refused")
	assert.Equal(t, refused, s, "a refusal keeps its status")

	// Release takes a claim back without a penalty, and only a claim: a doc refused meanwhile stays
	// refused, and one already delivered does not come back.
	require.NoError(t, repo.Release(t.Context(), []string{"putback", "refused", "sent"}))
	s, _ = find(t, coll, "putback")
	assert.Equal(t, stored{Status: 0, RetryCount: 2, ErrorMessage: "earlier"}, s)
	s, _ = find(t, coll, "refused")
	assert.Equal(t, refused, s, "Release must not send a refused doc again")
	_, ok = find(t, coll, "sent")
	assert.False(t, ok)

	assert.Equal(t, common.OutboxInProgress, statusOf(t, coll, "other"), "not named in any call")

	items, err := repo.ClaimPending(t.Context(), 10, outbox.ClaimFilter{})
	require.NoError(t, err)
	require.Len(t, items, 2, "the refused doc and the one in progress are not claimed")
	assert.Equal(t, "again", items[0].ID)
	assert.Equal(t, 3, items[0].AttemptCount)
	assert.Equal(t, "503", items[0].StatusMessage)
	assert.JSONEq(t, `{"topic":"shop:a","type":"x","data":{},"pushId":"again"}`, string(items[0].Payload))
	assert.Equal(t, "putback", items[1].ID)

	// an operator's unblock: a fresh attempt
	require.NoError(t, repo.Requeue(t.Context(), []string{"refused"}))
	s, _ = find(t, coll, "refused")
	assert.Equal(t, stored{}, s)
	assert.Equal(t, []string{"refused"}, claim(t, repo, 10))
}

// Only docs IN_PROGRESS longer than the threshold go back. The age is that of the claim, not of the
// doc: an old doc claimed a moment ago is being sent now, and returning it would send it twice.
func TestMongoRecoverStuckGoesByTheAgeOfTheClaim(t *testing.T) {
	repo, coll := collection(t)
	at := time.Now().Add(-time.Hour)
	insert(t, coll, "fresh", "EVENT", "g-fresh", at, 0, 0, "")
	require.Equal(t, []string{"fresh"}, claim(t, repo, 10))
	insert(t, coll, "s-01", "EVENT", "g-stuck", at, int(common.OutboxInProgress), 4, "earlier")
	insert(t, coll, "s-02", "EVENT", "g-stuck", at.Add(time.Second), int(common.OutboxInProgress), 0, "")
	insert(t, coll, "s-03", "EVENT", "g-stuck", at.Add(2*time.Second), 0, 0, "")
	insert(t, coll, "refused", "EVENT", "g-refused", at, int(common.OutboxBadRequest), 1, "400")
	// a claim stamped to the second, as versions before the fixed milliseconds wrote it
	insert(t, coll, "seconds", "EVENT", "g-seconds", at.Add(3*time.Second), int(common.OutboxInProgress), 0, "")
	_, err := coll.UpdateOne(t.Context(), bson.M{"id": "seconds"},
		bson.M{"$set": bson.M{"updated_at": at.UTC().Format(time.RFC3339)}})
	require.NoError(t, err)

	n, err := repo.RecoverStuck(t.Context(), 2*time.Hour)
	require.NoError(t, err)
	assert.Zero(t, n, "none is two hours old")

	n, err = repo.RecoverStuck(t.Context(), 5*time.Minute)
	require.NoError(t, err)
	assert.Equal(t, 3, n)
	s, _ := find(t, coll, "s-01")
	assert.Equal(t, stored{Status: 0, RetryCount: 4, ErrorMessage: "earlier"}, s, "no penalty")
	assert.Equal(t, common.OutboxInProgress, statusOf(t, coll, "fresh"))
	assert.Equal(t, common.OutboxBadRequest, statusOf(t, coll, "refused"))

	assert.Equal(t, []string{"s-01", "s-02", "s-03", "seconds"}, claim(t, repo, 10), "the group goes in order after recovery")
	n, err = repo.RecoverStuck(t.Context(), 5*time.Minute)
	require.NoError(t, err)
	assert.Zero(t, n, "the new claims are fresh")
}

// The processor on Mongo after another poller died mid-send: its docs are sent once they are stuck,
// ahead of the group's later docs, each once. A group whose claim is fresh is not touched.
func TestMongoProcessorTakesOverADeadPollersDocs(t *testing.T) {
	repo, coll := collection(t)
	at := time.Now().Add(-time.Hour)
	insert(t, coll, "f-01", "EVENT", "g-fresh", at, 0, 0, "")
	require.Equal(t, []string{"f-01"}, claim(t, repo, 10))
	insert(t, coll, "f-02", "EVENT", "g-fresh", at.Add(time.Second), 0, 0, "")
	insert(t, coll, "s-01", "EVENT", "g-stuck", at, int(common.OutboxInProgress), 0, "")
	insert(t, coll, "s-02", "EVENT", "g-stuck", at.Add(time.Second), int(common.OutboxInProgress), 0, "")
	insert(t, coll, "s-03", "EVENT", "g-stuck", at.Add(2*time.Second), 0, 0, "")

	var mu sync.Mutex
	var sent []string
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		var body struct {
			Items []struct {
				PushID string `json:"pushId"`
			} `json:"items"`
		}
		_ = json.NewDecoder(r.Body).Decode(&body)
		res := make([]map[string]string, len(body.Items))
		mu.Lock()
		defer mu.Unlock()
		for i, it := range body.Items {
			sent = append(sent, it.PushID)
			res[i] = map[string]string{"status": "SUCCESS"}
		}
		w.Header().Set("Content-Type", "application/json")
		_ = json.NewEncoder(w).Encode(map[string]any{"results": res})
	}))
	defer srv.Close()

	cfg := outbox.DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.PollInterval = 10 * time.Millisecond
	cfg.RecoveryInterval = 100 * time.Millisecond // the first polls come before the recovery
	cfg.RecoveryThreshold = 5 * time.Minute
	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { outbox.NewProcessor(cfg, repo).Run(ctx); close(done) }()
	assert.Eventually(t, func() bool {
		n, err := coll.CountDocuments(t.Context(), bson.M{"message_group": "g-stuck"})
		return err == nil && n == 0
	}, 10*time.Second, 20*time.Millisecond, "the dead poller's group was not delivered")
	time.Sleep(300 * time.Millisecond) // more polls and recoveries
	cancel()
	<-done

	mu.Lock()
	defer mu.Unlock()
	assert.Equal(t, []string{"s-01", "s-02", "s-03"}, sent)
	assert.Equal(t, common.OutboxInProgress, statusOf(t, coll, "f-01"))
	assert.Equal(t, common.OutboxPending, statusOf(t, coll, "f-02"))
}
