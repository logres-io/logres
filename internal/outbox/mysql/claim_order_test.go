//go:build integration

package mysql_test

import (
	"fmt"
	"slices"
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/outbox"
)

// The claim takes the oldest rows first: an older group before a younger one whose name sorts
// first, an old ungrouped row before young grouped ones, a group's rows in its own order and none
// while an earlier one is in progress. The SDK table's idx_outbox_messages_stuck serves it with no
// filesort.
func TestClaimTakesTheOldestFirst(t *testing.T) {
	repo, dsn := db(t)
	d := raw(t, dsn)
	at := time.Now().UTC().Add(-time.Minute)
	insert(t, d, "z-01", "zzz", at, 0, 0, "")
	insert(t, d, "u-01", "", at.Add(time.Millisecond), 0, 0, "")
	insert(t, d, "z-02", "zzz", at.Add(2*time.Millisecond), 0, 0, "")
	insert(t, d, "z-03", "zzz", at.Add(4*time.Millisecond), 0, 0, "")
	for i := range 3 {
		insert(t, d, fmt.Sprintf("a-%02d", i+1), "aaa", at.Add(time.Duration(10+i)*time.Millisecond), 0, 0, "")
	}
	claim := func(n int) []string {
		items, err := repo.ClaimPending(t.Context(), n, outbox.ClaimFilter{})
		require.NoError(t, err)
		ids := make([]string, len(items))
		for i, it := range items {
			ids[i] = it.ID
		}
		slices.Sort(ids)
		return ids
	}
	assert.Equal(t, outbox.ClaimOrderAge, repo.ClaimOrder())
	assert.Equal(t, []string{"u-01", "z-01", "z-02"}, claim(3), "the three oldest rows")
	assert.Equal(t, []string{"a-01", "a-02", "a-03"}, claim(10), "zzz waits for its rows in progress")
	require.NoError(t, repo.MarkSuccess(t.Context(), []string{"u-01", "z-01", "z-02", "a-01", "a-02", "a-03"}))
	assert.Equal(t, []string{"z-03"}, claim(10))

	// The plan follows the table's statistics: on a few pending rows the optimizer rightly sorts
	// them. The plan that matters is a backlog's, so give it one (20,000 pending rows, every
	// third sent) and fresh statistics before asking.
	_, err := d.ExecContext(t.Context(), `SET SESSION cte_max_recursion_depth = 30000`)
	require.NoError(t, err)
	_, err = d.ExecContext(t.Context(), `INSERT INTO outbox_messages (id, type, message_group, payload, status, created_at)
WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i + 1 FROM n WHERE i < 30000)
SELECT CONCAT('p-', LPAD(i, 6, '0')), 'EVENT', CONCAT('g', i % 400), '{}', IF(i % 3 = 0, 1, 0),
       TIMESTAMPADD(MICROSECOND, i * 1000, ?) FROM n`, at.Add(time.Second))
	require.NoError(t, err)
	_, err = d.ExecContext(t.Context(), `ANALYZE TABLE outbox_messages`)
	require.NoError(t, err)
	var plan string
	require.NoError(t, d.QueryRowContext(t.Context(), `EXPLAIN FORMAT=TREE SELECT id FROM outbox_messages
 WHERE status = 0
   AND (COALESCE(message_group, '') = '' OR message_group NOT IN (
         SELECT message_group FROM outbox_messages
          WHERE status = 9 AND message_group IS NOT NULL AND message_group <> ''))
 ORDER BY created_at, id LIMIT 100 FOR UPDATE SKIP LOCKED`).Scan(&plan))
	assert.Contains(t, plan, "using idx_outbox_messages_stuck", plan)
	assert.NotContains(t, strings.ToLower(plan), "sort", plan)
}

// The SDK table needs no new index; a table without one that serves the claim gets
// idx_outbox_messages_stuck, and a second run does nothing.
func TestCreateAgeIndex(t *testing.T) {
	repo, dsn := db(t)
	name, created, err := repo.CreateAgeIndex(t.Context())
	require.NoError(t, err)
	assert.Equal(t, "idx_outbox_messages_stuck", name)
	assert.False(t, created, "the SDK table has it")

	_, err = raw(t, dsn).ExecContext(t.Context(), `ALTER TABLE outbox_messages DROP INDEX idx_outbox_messages_stuck`)
	require.NoError(t, err)
	name, err = repo.AgeIndex(t.Context())
	require.NoError(t, err)
	assert.Empty(t, name, "(status, message_group, created_at) does not serve it")
	name, created, err = repo.CreateAgeIndex(t.Context())
	require.NoError(t, err)
	assert.Equal(t, "idx_outbox_messages_stuck", name)
	assert.True(t, created)
	_, created, err = repo.CreateAgeIndex(t.Context())
	require.NoError(t, err)
	assert.False(t, created, "a second run")
}
