//go:build integration

package processing_test

import (
	"context"
	"io"
	"net/http"
	"net/http/httptest"
	"sync"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

// Two jobs can share an id (an id collision: rows apart only in created_at),
// and the queue message names only the id. Both must be delivered: the older
// one settled must not answer for the newer one still waiting.
func TestProcess_TwoJobsUnderOneIDAreBothDelivered(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)

	var mu sync.Mutex
	var bodies []string
	target := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		body, _ := io.ReadAll(r.Body)
		mu.Lock()
		bodies = append(bodies, string(body))
		mu.Unlock()
		w.WriteHeader(http.StatusOK)
	}))
	defer target.Close()
	base, auth := harness(t, pool)

	id := tsid.GenerateUntyped()
	for n, age := range []string{"2 seconds", "1 second"} {
		_, err := pool.Exec(ctx,
			`INSERT INTO msg_dispatch_jobs (id, code, target_url, status, data_only, payload, max_retries, created_at)
			 VALUES ($1, 'proc:test:evt', $2, 'QUEUED', TRUE, $3, 3, now() - $4::interval)`,
			id, target.URL, []string{`{"job":"first"}`, `{"job":"second"}`}[n], age)
		require.NoError(t, err)
	}

	for range 2 {
		code, _ := callProcess(t, base, id, auth.Sign(id))
		require.Equal(t, http.StatusOK, code)
	}

	assert.ElementsMatch(t, []string{`{"job":"first"}`, `{"job":"second"}`}, bodies)
	var completed int
	require.NoError(t, pool.QueryRow(ctx,
		`SELECT count(*) FROM msg_dispatch_jobs WHERE id = $1 AND status = 'COMPLETED'`, id).Scan(&completed))
	assert.Equal(t, 2, completed)
}
