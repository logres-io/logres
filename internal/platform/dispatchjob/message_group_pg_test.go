//go:build integration

package dispatchjob_test

import (
	"context"
	"fmt"
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/testpg"
)

func TestFindWithFilters_MessageGroup(t *testing.T) {
	ctx := context.Background()
	p := testpg.ScratchDB(t, "dj_mg_filter")
	repo := dispatchjob.NewRepository(p)

	const (
		subA   = "sub_mgtest0000001"
		subB   = "sub_mgtest0000002"
		connA  = "con_mgtest000001"
		baseAt = "2026-10-01T12:00:00Z"
	)
	now := time.Now().UTC()

	_, err := p.Exec(ctx, `INSERT INTO msg_connections (id, code, name, service_account_id)
		VALUES ($1, 'mg-conn', 'MG Connection', 'svc_mgtest000001')`, connA)
	require.NoError(t, err)
	_, err = p.Exec(ctx, `INSERT INTO msg_subscriptions (id, code, name, target, connection_id)
		VALUES ($1, 'mg-sub-a', 'Orders Alpha', 'http://x', $3),
		       ($2, 'mg-sub-b', 'Orders Beta',  'http://x', NULL)`, subA, subB, connA)
	require.NoError(t, err)

	seedJob := func(id string, subID, connID, group *string, offset time.Duration) {
		t.Helper()
		at := now.Add(offset)
		_, err := p.Exec(ctx, `
			INSERT INTO msg_dispatch_jobs_read
				(id, code, target_url, subscription_id, connection_id, message_group,
				 kind, protocol, mode, status, max_retries, application, created_at, updated_at)
			VALUES ($1, 'orders:sales:order:created', 'http://x', $2, $3, $4,
				    'EVENT', 'HTTP_WEBHOOK', 'IMMEDIATE', 'FAILED', 3, 'orders', $5, $5)`,
			id, subID, connID, group, at)
		require.NoError(t, err)
	}

	sA, sB, cA := subA, subB, connA
	bareOrder := "orders:42"
	subAOrder := *dispatchjob.SubscriptionMessageGroup(subA, &bareOrder)
	subBOrder := *dispatchjob.SubscriptionMessageGroup(subB, &bareOrder)
	subAOther := subA + ":orders:43"
	litGroup := "orders:50%_lit"
	longEventGroup := strings.Repeat("segment:", 30) + "end" // > 200 chars -> sha256 digest form
	subALong := *dispatchjob.SubscriptionMessageGroup(subA, &longEventGroup)
	require.Contains(t, subALong, ":sha256:")

	seedJob("djmg000000001", nil, &cA, &bareOrder, -6*time.Minute) // direct fn.dispatch with bare group on connA
	seedJob("djmg000000002", &sA, nil, &subAOrder, -5*time.Minute) // fan-out job for subA (on connA)
	seedJob("djmg000000003", &sB, nil, &subBOrder, -4*time.Minute) // fan-out job for subB
	seedJob("djmg000000004", &sA, nil, &subAOther, -3*time.Minute) // another order on subA
	seedJob("djmg000000005", nil, nil, &litGroup, -2*time.Minute)  // literal LIKE metachars
	seedJob("djmg000000006", &sA, nil, &subALong, -1*time.Minute)  // long group (digest form)
	seedJob("djmg000000007", &sA, nil, nil, 0)                     // ungrouped

	idsOf := func(jobs []dispatchjob.DispatchJob) []string {
		out := make([]string, 0, len(jobs))
		for i := range jobs {
			out = append(out, jobs[i].ID)
		}
		return out
	}

	since := now.Add(-time.Hour)

	// 1. Exact bare match without subscription filter -> matches only bare group.
	g := bareOrder
	jobs, err := repo.FindWithFilters(ctx, dispatchjob.FilterParams{MessageGroup: &g, Since: &since})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000001"}, idsOf(jobs))

	// 2. Prefix match without subscription filter ("orders:*") -> bare orders groups only.
	pref := "orders:*"
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{MessageGroup: &pref, Since: &since})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000005", "djmg000000001"}, idsOf(jobs))

	// 3. Subscription-prefixed prefix match ("sub_mgtest0000001:orders:*").
	subPref := subA + ":orders:*"
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{MessageGroup: &subPref, Since: &since})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000004", "djmg000000002"}, idsOf(jobs))

	// 4. Literal LIKE metachars (%, _) in prefix are not wildcards.
	litPref := "orders:50%_*"
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{MessageGroup: &litPref, Since: &since})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000005"}, idsOf(jobs))

	// 5. Bare "*" matches all grouped jobs, excluding ungrouped djmg000000007.
	star := "*"
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{MessageGroup: &star, Since: &since})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000006", "djmg000000005", "djmg000000004", "djmg000000003", "djmg000000002", "djmg000000001"}, idsOf(jobs))

	// 6. Bare event group + SubscriptionID matches fan-out "<subID>:<group>".
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{
		SubscriptionID: &sA, MessageGroup: &g, Since: &since,
	})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000002"}, idsOf(jobs))

	// 7. Already-prefixed group + SubscriptionID works without double-prefixing.
	already := subAOrder
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{
		SubscriptionID: &sA, MessageGroup: &already, Since: &since,
	})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000002"}, idsOf(jobs))

	// 8. Long event group (>200 chars) + SubscriptionID matches sha256 digest form.
	lg := longEventGroup
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{
		SubscriptionID: &sA, MessageGroup: &lg, Since: &since,
	})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000006"}, idsOf(jobs))

	// 9. Bare event group + resolved SubscriptionName ("Orders*") matches both subA and subB fan-out jobs.
	subName := "Orders*"
	fp, err := repo.ResolveRefs(ctx, dispatchjob.FilterParams{
		SubscriptionName: &subName, MessageGroup: &g, Since: &since,
	})
	require.NoError(t, err)
	jobs, err = repo.FindWithFilters(ctx, fp)
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000003", "djmg000000002"}, idsOf(jobs))

	// CountMatches and MatchingIDs share where(), so requeue-by-filter sees the exact same jobs.
	buckets, err := repo.CountMatches(ctx, fp)
	require.NoError(t, err)
	require.Len(t, buckets, 1)
	assert.Equal(t, int64(2), buckets[0].Count)
	mids, err := repo.MatchingIDs(ctx, fp, 10)
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000002", "djmg000000003"}, mids)

	// 10. Bare event group + ConnectionCode matches BOTH direct connection job (bare group)
	// and the connection's subscription fan-out job (<subA>:<group>).
	connCode := "mg-conn"
	fp, err = repo.ResolveRefs(ctx, dispatchjob.FilterParams{
		ConnectionCode: &connCode, MessageGroup: &g, Since: &since,
	})
	require.NoError(t, err)
	jobs, err = repo.FindWithFilters(ctx, fp)
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000002", "djmg000000001"}, idsOf(jobs))

	// 11. Prefix ("orders:*") + SubscriptionName ("Orders Alpha") matches subA's orders:42 and orders:43.
	subAlpha := "Orders Alpha"
	fp, err = repo.ResolveRefs(ctx, dispatchjob.FilterParams{
		SubscriptionName: &subAlpha, MessageGroup: &pref, Since: &since,
	})
	require.NoError(t, err)
	jobs, err = repo.FindWithFilters(ctx, fp)
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000004", "djmg000000002"}, idsOf(jobs))

	// 12. Prefix ("orders:*") with >20 subscriptions exercises the starts_with fallback cleanly.
	manySubs := make([]string, 0, 25)
	manySubs = append(manySubs, subA, subB)
	for i := range 23 {
		manySubs = append(manySubs, fmt.Sprintf("sub_extra00000%03d", i))
	}
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{
		SubscriptionIDs: manySubs, MessageGroup: &pref, Since: &since,
	})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000004", "djmg000000003", "djmg000000002"}, idsOf(jobs))

	_ = baseAt
}

// TestMessageGroupIndexPlan pins that migration 196's partial composite index
// idx_msg_dispatch_jobs_read_message_group_created serves exact, prefix*, and
// subscription-expanded message_group queries in both custom and generic plans,
// and that the superseded single-column idx_msg_dispatch_jobs_read_message_group
// is gone.
func TestMessageGroupIndexPlan(t *testing.T) {
	ctx := context.Background()
	p := testpg.ScratchDB(t, "dj_mg_plan")

	// Verify migration 196 dropped the old single-column index.
	var oldIdxCount int
	require.NoError(t, p.QueryRow(ctx, `
		SELECT count(*)::int FROM pg_class
		 WHERE relkind = 'I' AND relname = 'idx_msg_dispatch_jobs_read_message_group'`).Scan(&oldIdxCount))
	assert.Equal(t, 0, oldIdxCount, "old single-column message_group index must be dropped")

	const nRows = 200_000
	_, err := p.Exec(ctx, `
	INSERT INTO msg_dispatch_jobs_read
		(id, code, target_url, subscription_id, message_group, kind, protocol, mode, status,
		 max_retries, application, created_at, updated_at)
	SELECT lpad(n::text, 13, '0'),
	       'orders:sales:order:created',
	       'http://x',
	       CASE WHEN n % 5 = 0 OR n % 5000 = 7 THEN 'sub_mgplan0000001'
	            ELSE 'sub_' || lpad((n % 100)::text, 13, '0') END,
	       CASE WHEN n % 5000 = 7 THEN 'sub_mgplan0000001:rare-order:42'
	            WHEN n % 4000 = 11 THEN 'rare-prefix:' || n
	            WHEN n % 3 = 0 THEN NULL
	            ELSE 'grp:' || (n % 500) END,
	       'EVENT', 'HTTP_WEBHOOK', 'IMMEDIATE', 'COMPLETED', 3, 'orders',
	       now() - interval '20 days' + n * (interval '20 days' / $1::int),
	       now() - interval '20 days' + n * (interval '20 days' / $1::int)
	  FROM generate_series(1, $1::int) n`, nRows)
	require.NoError(t, err)
	_, err = p.Exec(ctx, `ANALYZE msg_dispatch_jobs_read`)
	require.NoError(t, err)

	since := time.Now().UTC().Add(-10 * 24 * time.Hour)
	subID := "sub_mgplan0000001"
	exact := subID + ":rare-order:42"
	bare := "rare-order:42"
	prefix := "rare-prefix:*"

	cases := []struct {
		name string
		f    dispatchjob.FilterParams
	}{
		{"exact message group", dispatchjob.FilterParams{MessageGroup: &exact}},
		{"prefix message group", dispatchjob.FilterParams{MessageGroup: &prefix}},
		{"bare group + subscription", dispatchjob.FilterParams{SubscriptionID: &subID, MessageGroup: &bare}},
	}
	for _, tc := range cases {
		for _, mode := range []string{"force_custom_plan", "force_generic_plan"} {
			t.Run(tc.name+"/"+mode, func(t *testing.T) {
				f := tc.f
				f.Since = &since
				f.Limit = 100
				q, args := dispatchjob.ListSQL(f)
				plan, ms := explain(t, p, mode, q, args)
				t.Logf("PLAN %-46s %7.2f ms  %s", tc.name+"/"+mode, ms, plan.shape())
				assert.Contains(t, plan.shape(), "message_group_created_at", "partial composite index must serve message_group")
				assert.Empty(t, plan.seqScansWithData(), "no partition is scanned")
				assert.Less(t, ms, 500.0)
			})
		}
	}
}
