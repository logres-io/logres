//go:build integration

package processing_test

import (
	"context"
	"net/http"
	"net/http/httptest"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

// A job made 80 hours ago with a 72-hour limit is past its stored expiry. The
// time its connection, subscription or pool held it does not count, so it is
// delivered; without such a hold, or with a deadline of its own, it expires.
func TestProcess_TimeHeldDoesNotCountTowardsMaxAge(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	target := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) { w.WriteHeader(http.StatusOK) }))
	defer target.Close()
	base, auth := harness(t, pool)

	for name, c := range map[string]struct {
		kind         string // what held it for 20 hours; "" = nothing
		subscription bool
		want         string
	}{
		"subscription":   {"SUBSCRIPTION", true, "COMPLETED"},
		"its connection": {"CONNECTION", true, "COMPLETED"},
		"pool":           {"POOL", true, "COMPLETED"},
		"not held":       {"", true, "EXPIRED"},
		"own deadline":   {"POOL", false, "EXPIRED"},
	} {
		t.Run(name, func(t *testing.T) {
			job, sub, conn, dpool := tsid.GenerateUntyped(), tsid.GenerateUntyped(), tsid.GenerateUntyped(), tsid.GenerateUntyped()
			var subID *string
			if c.subscription {
				subID = &sub
				_, err := pool.Exec(ctx,
					`INSERT INTO msg_subscriptions (id, code, name, target, status, mode, source, connection_id)
					 VALUES ($1, $1, $1, $2, 'ACTIVE', 'IMMEDIATE', 'UI', $3)`, sub, target.URL, conn)
				require.NoError(t, err)
			}
			_, err := pool.Exec(ctx,
				`INSERT INTO msg_dispatch_jobs
				     (id, code, target_url, status, data_only, payload, max_retries, subscription_id, dispatch_pool_id, created_at, expires_at)
				 VALUES ($1, 'proc:test:evt', $2, 'QUEUED', TRUE, '{}', 3, $3, $4, now() - interval '80 hours', now() - interval '8 hours')`,
				job, target.URL, subID, dpool)
			require.NoError(t, err)
			if c.kind != "" {
				held := map[string]string{"SUBSCRIPTION": sub, "CONNECTION": conn, "POOL": dpool}[c.kind]
				_, err := pool.Exec(ctx,
					`INSERT INTO msg_delivery_holds (kind, target_id, started_at, ended_at)
					 VALUES ($1, $2, now() - interval '30 hours', now() - interval '10 hours')`, c.kind, held)
				require.NoError(t, err)
			}

			code, _ := callProcess(t, base, job, auth.Sign(job))
			require.Equal(t, http.StatusOK, code)
			status, _, _ := jobRow(t, pool, job)
			assert.Equal(t, c.want, status)
		})
	}
}
