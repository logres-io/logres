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
		subA  = "sub_mgtest0000001"
		subB  = "sub_mgtest0000002"
		connA = "con_mgtest000001"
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
	subAOrder := *dispatchjob.SubscriptionMessageGroup(subA, &bareOrder) // orders:42:sub_mgtest0000001
	subBOrder := *dispatchjob.SubscriptionMessageGroup(subB, &bareOrder) // orders:42:sub_mgtest0000002
	subAOther := "orders:43:" + subA
	litGroup := "orders:50%_lit"
	longEventGroup := strings.Repeat("segment:", 30) + "end" // > 200 chars -> sha256 digest form
	subALong := *dispatchjob.SubscriptionMessageGroup(subA, &longEventGroup)
	require.True(t, strings.HasPrefix(subALong, "sha256:") && strings.HasSuffix(subALong, ":"+subA))
	legacyOrder := subA + ":orders:99" // historical pre-suffix format

	seedJob("djmg000000001", nil, &cA, &bareOrder, -7*time.Minute)   // direct fn.dispatch with bare group on connA
	seedJob("djmg000000002", &sA, nil, &subAOrder, -6*time.Minute)   // postfixed fan-out job for subA (on connA)
	seedJob("djmg000000003", &sB, nil, &subBOrder, -5*time.Minute)   // postfixed fan-out job for subB
	seedJob("djmg000000004", &sA, nil, &subAOther, -4*time.Minute)   // another order on subA
	seedJob("djmg000000005", nil, nil, &litGroup, -3*time.Minute)    // literal LIKE metachars
	seedJob("djmg000000006", &sA, nil, &subALong, -2*time.Minute)    // long group (digest form)
	seedJob("djmg000000007", &sA, nil, &legacyOrder, -1*time.Minute) // legacy prefixed job
	seedJob("djmg000000008", &sA, nil, nil, 0)                       // ungrouped

	idsOf := func(jobs []dispatchjob.DispatchJob) []string {
		out := make([]string, 0, len(jobs))
		for i := range jobs {
			out = append(out, jobs[i].ID)
		}
		return out
	}

	since := now.Add(-time.Hour)

	// 1. Bare exact event group WITHOUT subscription filter matches bare AND all postfixed fan-out jobs across subscriptions!
	g := bareOrder
	jobs, err := repo.FindWithFilters(ctx, dispatchjob.FilterParams{MessageGroup: &g, Since: &since})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000003", "djmg000000002", "djmg000000001"}, idsOf(jobs))

	// 2. Full subscription-qualified group matches ONLY that subscription's group.
	full := subAOrder
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{MessageGroup: &full, Since: &since})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000002"}, idsOf(jobs))

	// 3. Prefix match without subscription filter ("orders:*") naturally finds direct AND all postfixed fan-out jobs!
	pref := "orders:*"
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{MessageGroup: &pref, Since: &since})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000005", "djmg000000004", "djmg000000003", "djmg000000002", "djmg000000001"}, idsOf(jobs))

	// 4. Literal LIKE metachars (%, _) in prefix are not wildcards.
	litPref := "orders:50%_*"
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{MessageGroup: &litPref, Since: &since})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000005"}, idsOf(jobs))

	// 5. Bare "*" matches all grouped jobs, excluding ungrouped djmg000000008.
	star := "*"
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{MessageGroup: &star, Since: &since})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000007", "djmg000000006", "djmg000000005", "djmg000000004", "djmg000000003", "djmg000000002", "djmg000000001"}, idsOf(jobs))

	// 6. Bare event group + SubscriptionID matches that subscription's postfixed group.
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{
		SubscriptionID: &sA, MessageGroup: &g, Since: &since,
	})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000002"}, idsOf(jobs))

	// 7. Bare event group + SubscriptionID also matches historical legacy prefixed jobs.
	legBare := "orders:99"
	jobs, err = repo.FindWithFilters(ctx, dispatchjob.FilterParams{
		SubscriptionID: &sA, MessageGroup: &legBare, Since: &since,
	})
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000007"}, idsOf(jobs))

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
	// and the connection's subscription fan-out job (<group>:<subA>).
	connCode := "mg-conn"
	fp, err = repo.ResolveRefs(ctx, dispatchjob.FilterParams{
		ConnectionCode: &connCode, MessageGroup: &g, Since: &since,
	})
	require.NoError(t, err)
	jobs, err = repo.FindWithFilters(ctx, fp)
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000002", "djmg000000001"}, idsOf(jobs))

	// 11. Prefix ("orders:*") + SubscriptionName ("Orders Alpha") matches subA's postfixed AND legacy prefixed jobs.
	subAlpha := "Orders Alpha"
	fp, err = repo.ResolveRefs(ctx, dispatchjob.FilterParams{
		SubscriptionName: &subAlpha, MessageGroup: &pref, Since: &since,
	})
	require.NoError(t, err)
	jobs, err = repo.FindWithFilters(ctx, fp)
	require.NoError(t, err)
	assert.Equal(t, []string{"djmg000000007", "djmg000000004", "djmg000000002"}, idsOf(jobs))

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
	assert.Equal(t, []string{"djmg000000007", "djmg000000004", "djmg000000003", "djmg000000002"}, idsOf(jobs))
}

// TestMessageGroupIndexPlan pins that migration 196's partial composite index
// idx_msg_dispatch_jobs_read_message_group_created serves exact, bare-event-group,
// prefix*, and subscription-expanded message_group queries in both custom and
// generic plans.
func TestMessageGroupIndexPlan(t *testing.T) {
	ctx := context.Background()
	p := testpg.ScratchDB(t, "dj_mg_plan")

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
	       CASE WHEN n % 5000 = 7 THEN 'rare-order:42:sub_mgplan0000001'
	            WHEN n % 4000 = 11 THEN 'rare-prefix:' || n || ':sub_mgplan0000001'
	            WHEN n % 3 = 0 THEN NULL
	            ELSE 'grp:' || (n % 500) || ':sub_' || lpad((n % 100)::text, 13, '0') END,
	       'EVENT', 'HTTP_WEBHOOK', 'IMMEDIATE', 'COMPLETED', 3, 'orders',
	       now() - interval '20 days' + n * (interval '20 days' / $1::int),
	       now() - interval '20 days' + n * (interval '20 days' / $1::int)
	  FROM generate_series(1, $1::int) n`, nRows)
	require.NoError(t, err)
	_, err = p.Exec(ctx, `ANALYZE msg_dispatch_jobs_read`)
	require.NoError(t, err)

	since := time.Now().UTC().Add(-10 * 24 * time.Hour)
	subID := "sub_mgplan0000001"
	exact := "rare-order:42:" + subID
	bare := "rare-order:42"
	prefix := "rare-prefix:*"

	cases := []struct {
		name string
		f    dispatchjob.FilterParams
	}{
		{"full postfixed message group", dispatchjob.FilterParams{MessageGroup: &exact}},
		{"bare event group across all subscriptions", dispatchjob.FilterParams{MessageGroup: &bare}},
		{"prefix message group across all subscriptions", dispatchjob.FilterParams{MessageGroup: &prefix}},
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
				t.Logf("PLAN %-52s %7.2f ms  %s", tc.name+"/"+mode, ms, plan.shape())
				assert.Contains(t, plan.shape(), "message_group_created_at", "partial composite index must serve message_group")
				assert.Empty(t, plan.seqScansWithData(), "no partition is scanned")
				assert.Less(t, ms, 500.0)
			})
		}
	}
}
