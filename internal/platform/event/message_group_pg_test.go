//go:build integration

package event_test

import (
	"context"
	"encoding/json"
	"fmt"
	"strings"
	"testing"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/testpg"
)

func TestFindWithFilters_MessageGroup(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	repo := event.NewRepository(pool)

	const typ = "mg.test.event"
	now := time.Now().UTC()

	seed := func(id string, group *string, offset time.Duration) {
		t.Helper()
		at := now.Add(offset)
		_, err := pool.Exec(ctx,
			`INSERT INTO msg_events_read (id, type, source, time, message_group, created_at)
			 VALUES ($1, $2, 'test://mg', $3, $4, $3)`,
			id, typ, at, group)
		require.NoError(t, err)
	}
	g1 := "orders:100"
	g2 := "orders:101"
	g3 := "orders:50%_lit"
	g4 := "billing:100"
	seed("evmgtest00001", &g1, -4*time.Minute)
	seed("evmgtest00002", &g2, -3*time.Minute)
	seed("evmgtest00003", &g3, -2*time.Minute)
	seed("evmgtest00004", &g4, -1*time.Minute)
	seed("evmgtest00005", nil, 0)

	idsOf := func(rows []event.Event) []string {
		out := make([]string, 0, len(rows))
		for i := range rows {
			out = append(out, rows[i].ID)
		}
		return out
	}

	// Exact match.
	exact := "orders:100"
	rows, err := repo.FindWithFilters(ctx, event.FilterParams{Types: []string{typ}, MessageGroup: &exact})
	require.NoError(t, err)
	assert.Equal(t, []string{"evmgtest00001"}, idsOf(rows))

	// Prefix match with trailing *.
	prefix := "orders:*"
	rows, err = repo.FindWithFilters(ctx, event.FilterParams{Types: []string{typ}, MessageGroup: &prefix})
	require.NoError(t, err)
	assert.Equal(t, []string{"evmgtest00003", "evmgtest00002", "evmgtest00001"}, idsOf(rows))

	// SQL LIKE metacharacters (%, _) in prefix are matched literally.
	litPrefix := "orders:50%_*"
	rows, err = repo.FindWithFilters(ctx, event.FilterParams{Types: []string{typ}, MessageGroup: &litPrefix})
	require.NoError(t, err)
	assert.Equal(t, []string{"evmgtest00003"}, idsOf(rows))

	// Bare "*" matches all non-null message groups (excludes ungrouped row).
	anyGroup := "*"
	rows, err = repo.FindWithFilters(ctx, event.FilterParams{Types: []string{typ}, MessageGroup: &anyGroup})
	require.NoError(t, err)
	assert.Equal(t, []string{"evmgtest00004", "evmgtest00003", "evmgtest00002", "evmgtest00001"}, idsOf(rows))
}

type evPlanNode struct {
	NodeType     string       `json:"Node Type"`
	Relation     string       `json:"Relation Name"`
	Index        string       `json:"Index Name"`
	ActualRows   float64      `json:"Actual Rows"`
	RemovedByFlt float64      `json:"Rows Removed by Filter"`
	Plans        []evPlanNode `json:"Plans"`
}

func (n evPlanNode) walk(fn func(evPlanNode)) {
	fn(n)
	for _, c := range n.Plans {
		c.walk(fn)
	}
}

func (n evPlanNode) shape() string {
	var parts []string
	n.walk(func(c evPlanNode) {
		s := c.NodeType
		if c.Index != "" {
			s += "(" + strings.TrimPrefix(c.Index, "msg_events_read_") + ")"
		} else if c.Relation != "" {
			s += "(" + strings.TrimPrefix(c.Relation, "msg_events_read_") + ")"
		}
		parts = append(parts, s)
	})
	return strings.Join(parts, " > ")
}

func (n evPlanNode) seqScansWithData() []string {
	var out []string
	n.walk(func(c evPlanNode) {
		if c.NodeType == "Seq Scan" && strings.HasPrefix(c.Relation, "msg_events_read") && c.ActualRows+c.RemovedByFlt > 0 {
			out = append(out, fmt.Sprintf("%s (kept %.0f, removed %.0f)", c.Relation, c.ActualRows, c.RemovedByFlt))
		}
	})
	return out
}

func explainEvents(t *testing.T, p *pgxpool.Pool, mode, sql string, args []any) (evPlanNode, float64) {
	t.Helper()
	ctx := context.Background()
	conn, err := p.Acquire(ctx)
	require.NoError(t, err)
	defer conn.Release()
	tx, err := conn.Begin(ctx)
	require.NoError(t, err)
	defer func() { _ = tx.Rollback(ctx) }()
	_, err = tx.Exec(ctx, "SET LOCAL plan_cache_mode = "+mode)
	require.NoError(t, err)
	rows, err := tx.Query(ctx, "EXPLAIN (ANALYZE, BUFFERS, FORMAT JSON) "+sql, args...)
	require.NoError(t, err)
	raw, err := pgx.CollectOneRow(rows, pgx.RowTo[[]byte])
	require.NoError(t, err)
	var top []struct {
		Plan     evPlanNode `json:"Plan"`
		ExecTime float64    `json:"Execution Time"`
	}
	require.NoError(t, json.Unmarshal(raw, &top), string(raw))
	return top[0].Plan, top[0].ExecTime
}

// TestMessageGroupIndexPlan pins that migration 196's partial composite index
// idx_msg_events_read_message_group_created serves both exact and prefix*
// message_group filters in both custom and generic prepared-statement plans.
func TestMessageGroupIndexPlan(t *testing.T) {
	ctx := context.Background()
	p := testpg.ScratchDB(t, "ev_mg_plan")
	const nRows = 200_000
	_, err := p.Exec(ctx, `
	INSERT INTO msg_events_read (id, type, source, time, message_group, created_at)
	SELECT lpad(n::text, 13, '0'),
	       'orders:sales:order:created',
	       'orders-service',
	       now() - interval '20 days' + n * (interval '20 days' / $1::int),
	       CASE WHEN n % 5000 = 7 THEN 'rare-group:42'
	            WHEN n % 4000 = 11 THEN 'rare-prefix:' || n
	            WHEN n % 3 = 0 THEN NULL
	            ELSE 'grp:' || (n % 500) END,
	       now() - interval '20 days' + n * (interval '20 days' / $1::int)
	  FROM generate_series(1, $1::int) n`, nRows)
	require.NoError(t, err)
	_, err = p.Exec(ctx, `ANALYZE msg_events_read`)
	require.NoError(t, err)

	since := time.Now().UTC().Add(-10 * 24 * time.Hour)
	exact := "rare-group:42"
	prefix := "rare-prefix:*"

	for _, tc := range []struct {
		name  string
		group string
	}{
		{"exact message group", exact},
		{"prefix message group", prefix},
	} {
		for _, mode := range []string{"force_custom_plan", "force_generic_plan"} {
			t.Run(tc.name+"/"+mode, func(t *testing.T) {
				g := tc.group
				q, args := event.ListSQL(event.FilterParams{
					MessageGroup: &g,
					Since:        &since,
					Limit:        100,
					WithoutData:  true,
				})
				plan, ms := explainEvents(t, p, mode, q, args)
				t.Logf("PLAN %-42s %7.2f ms  %s", tc.name+"/"+mode, ms, plan.shape())
				assert.Contains(t, plan.shape(), "message_group_created_at", "partial composite index must serve message_group")
				assert.Empty(t, plan.seqScansWithData(), "no partition is scanned")
				assert.Less(t, ms, 500.0)
			})
		}
	}
}
