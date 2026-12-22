//go:build integration

package server

import (
	"context"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/application"
	"github.com/logres-io/logres/internal/platform/connection"
	"github.com/logres-io/logres/internal/platform/dispatchpool"
	"github.com/logres-io/logres/internal/platform/function"
	"github.com/logres-io/logres/internal/platform/processmanager"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

// A definition stored before the registration rules, or a connection whose
// account changed since, must not get a job signed as another application.
func TestEmittedJobSignerIsCheckedWhenSent(t *testing.T) {
	pool := testpg.Pool(t)
	ctx := context.Background()
	shop, bank := testpg.EnsureApplication(t, "pmemit-shop"), testpg.EnsureApplication(t, "pmemit-bank")
	_, err := pool.Exec(ctx, `UPDATE app_applications SET default_base_url = 'https://' || code || '.example' WHERE id = ANY($1)`, []string{shop, bank})
	require.NoError(t, err)
	connect := func(code, app string) {
		sa := tsid.Generate(tsid.ServiceAccount)
		_, err := pool.Exec(ctx, `INSERT INTO iam_service_accounts (id, code, name, application_id) VALUES ($1, $1, $1, $2)`, sa, app)
		require.NoError(t, err)
		_, err = pool.Exec(ctx, `INSERT INTO msg_connections (id, code, name, service_account_id, status) VALUES ($1, $2, $2, $3, 'ACTIVE')`,
			tsid.Generate(tsid.Connection), code, sa)
		require.NoError(t, err)
	}
	connect("pmemit-as-shop", shop)
	connect("pmemit-as-bank", bank)
	r := newPMTargetResolver(EnvCfg{}, &repoSet{
		applicationRepo: application.NewRepository(pool), connectionRepo: connection.NewRepository(pool),
		serviceAccountRepo: serviceaccount.NewRepository(pool), functionRepo: function.NewRepository(pool),
		dispatchPoolRepo: dispatchpool.NewRepository(pool),
	})

	for _, tc := range []struct {
		name string
		job  processmanager.EmittedJob
		url  string // "" = refused
	}{
		{"own code", processmanager.EmittedJob{Code: "pmemit-shop:notify"}, "https://pmemit-shop.example/webhooks/flowcatalyst"},
		{"own code, another's account", processmanager.EmittedJob{Code: "pmemit-shop:notify", Connection: "pmemit-as-bank"}, ""},
		{"another's code", processmanager.EmittedJob{Code: "pmemit-bank:pay"}, ""},
		{"another's code to a chosen address", processmanager.EmittedJob{Code: "pmemit-bank:pay", TargetURL: "https://x.example"}, ""},
		{"another's code, own account", processmanager.EmittedJob{Code: "pmemit-bank:pay", Connection: "pmemit-as-shop"}, "https://pmemit-bank.example/webhooks/flowcatalyst"},
		{"another's code, allowed", processmanager.EmittedJob{Code: "pmemit-bank:pay", Allowed: true}, "https://pmemit-bank.example/webhooks/flowcatalyst"},
		{"another's code, allowed, to a chosen address", processmanager.EmittedJob{Code: "pmemit-bank:pay", Allowed: true, TargetURL: "https://x.example"}, ""},
	} {
		t.Run(tc.name, func(t *testing.T) {
			tc.job.ManagerCode, tc.job.ClientID = "pmemit-shop:sales:flow", "clt_x"
			url, _, _, _, err := r.resolveEmittedJobTarget(ctx, tc.job)
			if tc.url == "" {
				require.Error(t, err)
				assert.Contains(t, err.Error(), "may not send")
				return
			}
			require.NoError(t, err)
			assert.Equal(t, tc.url, url)
		})
	}

	conn := "pmemit-as-bank"
	_, err = r.lookupRemoteSigningSecret(ctx, processmanager.Manager{Code: "pmemit-shop:sales:flow", ConnectionCode: &conn})
	assert.Error(t, err, "nor are the calls to the manager's own endpoint")
}
