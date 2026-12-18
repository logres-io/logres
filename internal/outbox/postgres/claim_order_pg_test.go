//go:build integration

package postgres_test

import (
	"context"
	"errors"
	"fmt"
	"os"
	"slices"
	"strings"
	"testing"
	"time"

	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/outbox"
	outboxpg "github.com/logres-io/logres/internal/outbox/postgres"
)

// tableWithoutAgeIndex is a table created before the oldest-first claim index existed: the SDK
// schema with its three indexes and no idx_outbox_messages_pending_age.
func tableWithoutAgeIndex(t *testing.T) *pgxpool.Pool {
	t.Helper()
	pool := table(t)
	_, err := pool.Exec(t.Context(), `DROP INDEX `+outbox.PendingAgeIndex)
	require.NoError(t, err)
	return pool
}

func claimIDs(t *testing.T, repo *outboxpg.Repository, n int) []string {
	t.Helper()
	items, err := repo.ClaimPending(t.Context(), n, outbox.ClaimFilter{})
	require.NoError(t, err)
	out := make([]string, len(items))
	for i, it := range items {
		out[i] = it.ID
	}
	slices.Sort(out)
	return out
}

// seedTwoGroups writes group "zzz" (old rows, a late name), one old ungrouped row, and group "aaa"
// (young rows, an early name).
func seedTwoGroups(t *testing.T, pool *pgxpool.Pool) {
	t.Helper()
	at := time.Now().UTC().Add(-time.Minute)
	insert(t, pool, "z-01", "zzz", at, 0, 0, "")
	insert(t, pool, "u-01", "", at.Add(time.Millisecond), 0, 0, "")
	insert(t, pool, "z-02", "zzz", at.Add(2*time.Millisecond), 0, 0, "")
	insert(t, pool, "z-03", "zzz", at.Add(4*time.Millisecond), 0, 0, "")
	for i := range 3 {
		insert(t, pool, fmt.Sprintf("a-%02d", i+1), "aaa", at.Add(time.Duration(10+i)*time.Millisecond), 0, 0, "")
	}
}

// With the age index the claim takes the oldest rows first: the older group before the younger one
// though its name sorts later, an old ungrouped row before young grouped ones, and never a group's
// later row without its earlier ones (nor while an earlier one is in progress).
func TestAgeOrderServesTheOldestFirstAndKeepsGroupOrder(t *testing.T) {
	pool := table(t)
	repo := outboxpg.New(pool)
	seedTwoGroups(t, pool)

	assert.Equal(t, []string{"u-01", "z-01", "z-02"}, claimIDs(t, repo, 3), "the three oldest rows")
	assert.Equal(t, outbox.ClaimOrderAge, repo.ClaimOrder())

	// zzz has rows in progress: its z-03 waits though it is older than aaa's rows
	assert.Equal(t, []string{"a-01", "a-02", "a-03"}, claimIDs(t, repo, 10))
	require.NoError(t, repo.MarkSuccess(t.Context(), []string{"u-01", "z-01", "z-02", "a-01", "a-02", "a-03"}))
	assert.Equal(t, []string{"z-03"}, claimIDs(t, repo, 10))
}

// Many groups with an even, interleaved backlog: every claim takes, per group, a prefix of the
// group's pending rows (its oldest), and across groups the oldest heads.
func TestAgeOrderClaimIsAPrefixOfEveryGroup(t *testing.T) {
	pool := table(t)
	repo := outboxpg.New(pool)
	at := time.Now().UTC().Add(-time.Hour)
	const groups, perGroup = 20, 10
	created := map[string]time.Time{}
	for i := range groups * perGroup {
		id := fmt.Sprintf("r-%04d", i)
		g := fmt.Sprintf("g-%02d", groups-1-i%groups) // names run against age
		created[id] = at.Add(time.Duration(i) * time.Millisecond)
		insert(t, pool, id, g, created[id], 0, 0, "")
	}
	pending := groups * perGroup
	var last time.Time
	for pending > 0 {
		items, err := repo.ClaimPending(t.Context(), 7, outbox.ClaimFilter{})
		require.NoError(t, err)
		require.NotEmpty(t, items)
		ids := make([]string, 0, len(items))
		for _, it := range items {
			ids = append(ids, it.ID)
			// the claim is the oldest pending rows: nothing older is left behind
			var older int
			require.NoError(t, pool.QueryRow(t.Context(),
				`SELECT count(*) FROM outbox_messages WHERE status = 0 AND created_at < $1`, it.CreatedAt).Scan(&older))
			assert.Zero(t, older, "row %s claimed while an older one waits", it.ID)
			assert.False(t, it.CreatedAt.Before(last), "claims go forward in age")
		}
		for _, it := range items {
			last = later(last, it.CreatedAt)
		}
		require.NoError(t, repo.MarkSuccess(t.Context(), ids))
		pending -= len(items)
	}
}

func later(a, b time.Time) time.Time {
	if b.After(a) {
		return b
	}
	return a
}

// Without the index the claim keeps the message-group order and warns once; an index built while
// running is picked up at the next look, without a restart; create-index is idempotent.
func TestClaimOrderFollowsTheAgeIndex(t *testing.T) {
	pool := tableWithoutAgeIndex(t)
	logs := captureLogs(t)
	repo := outboxpg.New(pool)
	repo.SetOrderRecheck(300 * time.Millisecond)
	seedTwoGroups(t, pool)

	order, err := repo.DetectClaimOrder(t.Context())
	require.NoError(t, err)
	assert.Equal(t, outbox.ClaimOrderGroup, order)
	assert.Equal(t, []string{"a-01", "a-02", "a-03"}, claimIDs(t, repo, 3), "groups by name: aaa first, though younger")
	_, err = repo.DetectClaimOrder(t.Context())
	require.NoError(t, err)
	assert.Equal(t, 1, strings.Count(logs.String(), "level=WARN"), "one warning: %s", logs.String())
	assert.Contains(t, logs.String(), outbox.CreateIndexCommand)
	assert.Contains(t, logs.String(), outbox.PendingAgeIndex)
	require.NoError(t, repo.Release(t.Context(), []string{"a-01", "a-02", "a-03"}))

	res, err := repo.CreatePendingAgeIndex(t.Context())
	require.NoError(t, err)
	assert.Equal(t, outboxpg.CreateIndexResult{Created: true, Index: outbox.PendingAgeIndex}, res)
	res, err = repo.CreatePendingAgeIndex(t.Context())
	require.NoError(t, err, "a second run")
	assert.Equal(t, outboxpg.CreateIndexResult{Created: false, Index: outbox.PendingAgeIndex}, res, "nothing to do")

	assert.Equal(t, outbox.ClaimOrderGroup, repo.ClaimOrder(), "until the next look")
	time.Sleep(400 * time.Millisecond)
	assert.Equal(t, []string{"u-01", "z-01", "z-02"}, claimIDs(t, repo, 3), "the oldest first")
	assert.Equal(t, outbox.ClaimOrderAge, repo.ClaimOrder())
	assert.Contains(t, logs.String(), "outbox claims the oldest pending rows first")
	assert.Equal(t, 1, strings.Count(logs.String(), "level=WARN"), "no further warning")
}

// An index still being built CONCURRENTLY, or left INVALID by a cancelled build, does not serve:
// the claim keeps the group order, the warning says so, and create-index refuses until it is
// dropped.
func TestInvalidAgeIndexDoesNotCount(t *testing.T) {
	pool := tableWithoutAgeIndex(t)
	logs := captureLogs(t)
	repo := outboxpg.New(pool)
	seedTwoGroups(t, pool)

	// A writer's open transaction holds the build in its wait for the table's writers.
	writer, err := pool.Begin(t.Context())
	require.NoError(t, err)
	_, err = writer.Exec(t.Context(), `INSERT INTO outbox_messages (id, type, payload) VALUES ('w-01', 'EVENT', '{}')`)
	require.NoError(t, err)
	builder, err := pool.Acquire(t.Context())
	require.NoError(t, err)
	defer builder.Release()
	var builderPID int
	require.NoError(t, builder.QueryRow(t.Context(), `SELECT pg_backend_pid()`).Scan(&builderPID))
	built := make(chan error, 1)
	go func() {
		_, err := builder.Exec(t.Context(), outbox.CreatePendingAgeIndexPostgres)
		built <- err
	}()
	eventually(t, 10*time.Second, "the build to register its index", func() bool {
		found, err := repo.FindAgeIndexes(t.Context())
		return err == nil && len(found.Invalid) == 1
	})
	found, err := repo.FindAgeIndexes(t.Context())
	require.NoError(t, err)
	assert.Empty(t, found.Usable, "a build under way is not valid yet")
	order, err := repo.DetectClaimOrder(t.Context())
	require.NoError(t, err)
	assert.Equal(t, outbox.ClaimOrderGroup, order)

	// the operator cancels the build (as psql's Ctrl-C does): the index stays, INVALID
	_, err = pool.Exec(t.Context(), `SELECT pg_cancel_backend($1)`, builderPID)
	require.NoError(t, err)
	require.ErrorContains(t, <-built, "canceling statement")
	require.NoError(t, writer.Rollback(t.Context()))
	found, err = repo.FindAgeIndexes(t.Context())
	require.NoError(t, err)
	assert.Equal(t, outboxpg.AgeIndexes{Invalid: []string{outbox.PendingAgeIndex}}, found)

	repo2 := outboxpg.New(pool) // a poller starting now
	order, err = repo2.DetectClaimOrder(t.Context())
	require.NoError(t, err)
	assert.Equal(t, outbox.ClaimOrderGroup, order)
	assert.Equal(t, []string{"a-01", "a-02", "a-03"}, claimIDs(t, repo2, 3))
	assert.Contains(t, logs.String(), "invalid="+outbox.PendingAgeIndex)

	_, err = repo2.CreatePendingAgeIndex(t.Context())
	require.ErrorIs(t, err, outboxpg.ErrInvalidAgeIndex)
	assert.Contains(t, err.Error(), "DROP INDEX CONCURRENTLY "+outbox.PendingAgeIndex)
	found, err = repo.FindAgeIndexes(t.Context())
	require.NoError(t, err)
	assert.Equal(t, []string{outbox.PendingAgeIndex}, found.Invalid, "not dropped by the command")

	_, err = pool.Exec(t.Context(), `DROP INDEX CONCURRENTLY `+outbox.PendingAgeIndex)
	require.NoError(t, err)
	res, err := repo2.CreatePendingAgeIndex(t.Context())
	require.NoError(t, err)
	assert.True(t, res.Created)
}

// The index is found by definition: an operator's equivalent index counts whatever its name, one
// that cannot serve the claim does not; every index counted is the one the planner walks for the
// claim, with no sort.
func TestAgeIndexIsFoundByDefinition(t *testing.T) {
	for _, tc := range []struct {
		name, ddl string
		serves    bool
	}{
		{"the official", outbox.CreatePendingAgeIndexPostgres, true},
		{"status first and partial", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages (status, created_at, id) WHERE status = 0`, true},
		{"status first on the whole table", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages (status, created_at, id)`, true},
		{"smallint literal", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages (created_at, id) WHERE status = 0::smallint`, true},
		{"with included columns", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages (created_at, id) INCLUDE (message_group) WHERE status = 0`, true},
		{"no predicate", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages (created_at, id)`, false},
		{"other predicate", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages (created_at, id) WHERE status = 9`, false},
		{"descending", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages (created_at DESC, id DESC) WHERE status = 0`, false},
		{"other collation", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages (created_at, id COLLATE "C") WHERE status = 0`, false},
		{"pattern opclass", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages (created_at, id varchar_pattern_ops) WHERE status = 0`, false},
		{"created_at alone", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages (created_at) WHERE status = 0`, false},
		{"hash", `CREATE INDEX CONCURRENTLY ops_age ON outbox_messages USING hash (created_at) WHERE status = 0`, false},
	} {
		t.Run(tc.name, func(t *testing.T) {
			pool := tableWithoutAgeIndex(t)
			repo := outboxpg.New(pool)
			_, err := pool.Exec(t.Context(), tc.ddl)
			require.NoError(t, err)
			order, err := repo.DetectClaimOrder(t.Context())
			require.NoError(t, err)
			if !tc.serves {
				assert.Equal(t, outbox.ClaimOrderGroup, order)
				return
			}
			assert.Equal(t, outbox.ClaimOrderAge, order)
			// enough rows that the planner prefers an index to a sort
			_, err = pool.Exec(t.Context(), `
INSERT INTO outbox_messages (id, type, message_group, payload, status, created_at)
SELECT lpad(i::text, 26, '0'), 'PUSH', 'g' || (i % 50), '{}', CASE WHEN i % 10 = 0 THEN 9 ELSE 0 END,
       now() - interval '1 hour' + i * interval '1 ms'
  FROM generate_series(1, 20000) i;
ANALYZE outbox_messages`)
			require.NoError(t, err)
			found, err := repo.FindAgeIndexes(t.Context())
			require.NoError(t, err)
			require.Len(t, found.Usable, 1)
			var plan strings.Builder
			rows, err := pool.Query(t.Context(), `EXPLAIN SELECT id FROM outbox_messages WHERE status = 0
  AND (COALESCE(message_group, '') = '' OR message_group NOT IN (
        SELECT message_group FROM outbox_messages WHERE status = 9 AND message_group IS NOT NULL AND message_group <> ''))
ORDER BY created_at, id LIMIT 100 FOR UPDATE SKIP LOCKED`)
			require.NoError(t, err)
			for rows.Next() {
				var line string
				require.NoError(t, rows.Scan(&line))
				plan.WriteString(line + "\n")
			}
			require.NoError(t, rows.Err())
			assert.Contains(t, plan.String(), "using "+found.Usable[0]+" on outbox_messages", plan.String())
			assert.NotContains(t, plan.String(), "Sort", plan.String())
		})
	}
}

// A poller's leadership session keeps a transaction open; the CONCURRENTLY build does not wait
// for it (it holds no lock on the table and, between its statements, no snapshot).
func TestCreateIndexDoesNotWaitForTheLeadersOpenTransaction(t *testing.T) {
	pool := tableWithoutAgeIndex(t)
	repo := outboxpg.New(pool)
	lock, err := repo.Lock(t.Context())
	require.NoError(t, err)
	el := outboxpg.NewLeadership(pool.Config().ConnConfig, lock, outboxpg.LeaderOptions{
		Lease: time.Second, ApplicationName: "test-create-index-leader",
		Alive: time.Now, StallAfter: time.Minute,
	})
	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan error, 1)
	go func() { done <- el.Run(ctx) }()
	defer func() { cancel(); assert.NoError(t, <-done) }()
	eventually(t, 10*time.Second, "the leadership", el.IsLeader)

	bctx, bcancel := context.WithTimeout(t.Context(), 20*time.Second)
	defer bcancel()
	res, err := repo.CreatePendingAgeIndex(bctx)
	require.NoError(t, err, "built while the leader's transaction is open")
	assert.True(t, res.Created)
	assert.True(t, el.IsLeader(), "the leader kept its lock")
}

// InitSchema builds the age index with a new table and leaves an existing table alone.
func TestInitSchemaBuildsTheAgeIndexWithANewTableOnly(t *testing.T) {
	pool := tableWithoutAgeIndex(t)
	repo := outboxpg.New(pool)
	require.NoError(t, repo.InitSchema(t.Context()), "on the existing table")
	found, err := repo.FindAgeIndexes(t.Context())
	require.NoError(t, err)
	assert.Empty(t, found.Usable, "an existing table is not indexed at start")

	t.Run("new table", func(t *testing.T) { // a schema of its own
		fresh := emptySchema(t)
		require.NoError(t, outboxpg.New(fresh).InitSchema(t.Context()))
		found, err := outboxpg.New(fresh).FindAgeIndexes(t.Context())
		require.NoError(t, err)
		assert.Equal(t, []string{outbox.PendingAgeIndex}, found.Usable)
	})
}

// create-index on a schema without the table says so.
func TestCreateIndexWithoutTheTable(t *testing.T) {
	_, err := outboxpg.New(emptySchema(t)).CreatePendingAgeIndex(t.Context())
	require.Error(t, err)
	assert.False(t, errors.Is(err, outboxpg.ErrInvalidAgeIndex))
	assert.Contains(t, err.Error(), "create-table")
}

// The SDK migrations (001 then 002, each SDK's copy the same) give a table the poller claims from
// oldest first; 002 runs as a statement of its own, as a migration tool runs it outside a
// transaction.
func TestSDKMigrationsGiveTheAgeOrder(t *testing.T) {
	const dir = "../../../clients/%s/migrations/postgresql/"
	read := func(sdk, file string) string {
		b, err := os.ReadFile(fmt.Sprintf(dir, sdk) + file)
		require.NoError(t, err)
		return string(b)
	}
	const m2 = "002_create_outbox_messages_pending_age_index.sql"
	for _, sdk := range []string{"typescript-sdk", "rust-sdk"} {
		assert.Equal(t, read("java-sdk", m2), read(sdk, m2), sdk)
	}
	pool := emptySchema(t)
	_, err := pool.Exec(t.Context(), read("java-sdk", "001_create_outbox_messages.sql"))
	require.NoError(t, err)
	repo := outboxpg.New(pool)
	order, err := repo.DetectClaimOrder(t.Context())
	require.NoError(t, err)
	assert.Equal(t, outbox.ClaimOrderGroup, order, "001 alone")
	_, err = pool.Exec(t.Context(), read("java-sdk", m2))
	require.NoError(t, err)
	_, err = pool.Exec(t.Context(), read("java-sdk", m2))
	require.NoError(t, err, "again: IF NOT EXISTS")
	order, err = repo.DetectClaimOrder(t.Context())
	require.NoError(t, err)
	assert.Equal(t, outbox.ClaimOrderAge, order, "with 002")
}
