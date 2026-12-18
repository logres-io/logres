//go:build integration

package pushgw

import (
	"context"
	"crypto/rand"
	"encoding/base64"
	"encoding/json"
	"io"
	"maps"
	"net/http"
	"os"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"seroni.logres.io/go/database"
	"seroni.logres.io/go/fw"
	"seroni.logres.io/go/push"

	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/tsid"
)

// frameworkService starts a framework service as a Logres application runs one: the push module
// with push.driver platform (the default of a service) and a push.ticket.key of its own, its
// database the world's. Its tickets are minted by the module's own checked mint, and its rules and
// public keys reach the gateway with the body the module gives the logres module's sync.
func (w *world) frameworkService(appCode string, declare func(*push.Declared)) *push.Pushes {
	w.t.Helper()
	seed := make([]byte, 32)
	_, _ = rand.Read(seed)
	env, err := instanceEnv(w.url, 2)
	require.NoError(w.t, err)
	maps.Copy(env, map[string]string{"APP_ENV": "test", "PUSH_TICKET_KEY": "svc-k1:" + base64.RawURLEncoding.EncodeToString(seed)})
	dir, err := instanceConfigDir()
	require.NoError(w.t, err)
	defer func() { _ = os.RemoveAll(dir) }()

	app := fw.New(appCode, fw.WithEnvironment(env), fw.WithConfigDir(dir), fw.WithOutput(io.Discard, io.Discard))
	dbd := database.Declare(app)
	pd := push.Declare(app)
	declare(pd)
	var svc *push.Pushes
	run, err := app.Start(w.t.Context(), func(ctx context.Context, b *fw.Boot) (fw.Serve, error) {
		dbs, err := database.Connect(ctx, b, dbd)
		if err != nil {
			return nil, err
		}
		db, _ := dbs.Default()
		if svc, err = pd.Build(ctx, b, db, nil); err != nil { // a service takes no locks
			return nil, err
		}
		return fw.ServeFunc(func(ctx context.Context) error { <-ctx.Done(); return nil }), nil
	})
	require.NoError(w.t, err)
	w.t.Cleanup(func() { _ = run.Shutdown() })
	require.True(w.t, svc.UsesPlatform(), "a service publishes through the gateway")
	return svc
}

// syncService stores what the service syncs (its rules and the JWKS of its ticket keys), as the
// platform's push sync endpoint does, and reloads the gateway's caches.
func (w *world) syncService(n *node, svc *push.Pushes) {
	w.t.Helper()
	gs := svc.GatewaySync()
	rules := make([]SyncRule, 0, len(gs.Rules))
	for _, r := range gs.Rules {
		rules = append(rules, SyncRule{Pattern: r.Pattern, Requires: r.Requires, Public: r.Public})
	}
	var jwks struct {
		Keys []struct{ Kty, Crv, X, Kid string } `json:"keys"`
	}
	require.NoError(w.t, json.Unmarshal(gs.Keys, &jwks))
	keys := make([]SyncKey, 0, len(jwks.Keys))
	for _, k := range jwks.Keys {
		jwk, _ := json.Marshal(map[string]string{"kty": k.Kty, "crv": k.Crv, "x": k.X, "kid": k.Kid})
		keys = append(keys, SyncKey{Kid: k.Kid, JWK: jwk})
	}
	require.NoError(w.t, ValidateSync(svc.Application(), rules, keys))
	_, err := NewConfigRepo(w.pool).ReplaceRulesAndKeys(w.t.Context(), w.apps[svc.Application()], rules, keys)
	require.NoError(w.t, err)
	require.NoError(w.t, n.gw.Store().Reload(w.t.Context()))
}

// ingestFor posts one push to the gateway's ingest with the client named by clientCode, as the
// outbox processor posts a framework service's PUSH row, and requires it accepted.
func (w *world) ingestFor(n *node, clientCode, topic string, data map[string]any) {
	w.t.Helper()
	tok, _ := w.bearer(who{scope: principal.ScopeAnchor, perms: []string{PermIngest}})
	res := n.do(request{path: IngestPath, header: bearerHeader(tok), body: map[string]any{"items": []map[string]any{
		{"topic": topic, "type": "order.updated", "data": data, "clientCode": clientCode},
	}}})
	require.Equal(w.t, http.StatusOK, res.status, string(res.body))
	results, _ := res.json()["results"].([]any)
	require.Len(w.t, results, 1)
	require.Equal(w.t, "SUCCESS", results[0].(map[string]any)["status"], string(res.body))
}

// serviceContext is the Context a framework service has for a request of acme's user: the client
// is named by its identifier (go/auth HomeClient), not the platform's id.
func serviceContext(client string) fw.Context {
	return fw.ContextFor(fw.MustClientID(client)).
		WithPrincipal(fw.MustPrincipalID("prn_0user1")).
		WithPermissions(fw.MustPermission("shop:order:view"))
}

// The path a framework service takes (defect of 2026-12-18): its ticket names the client by
// identifier, its push is ingested with clientCode the identifier and logged under the client's id.
// The gateway resolves the ticket's client to that id at subscribe, so the stream hears the push;
// with bearer credentials as well, the ticket is the credentials' client, not a mismatch.
func TestFrameworkTicketByIdentifierHearsItsPushes(t *testing.T) {
	w := newWorld(t, "shop")
	acmeID := tsid.Generate(tsid.Client)
	w.clientRow(acmeID, "acme")
	n := w.start()
	svc := w.frameworkService("shop", func(d *push.Declared) {
		d.Topic("shop:order:{id}", push.Requires("shop:order:view"))
	})
	w.syncService(n, svc)
	ticket, err := svc.TicketUnderRules(serviceContext("acme"), "shop:order:7")
	require.NoError(t, err)

	t.Run("tickets alone", func(t *testing.T) {
		res := n.subscribe(withTickets(subscribeBody("shop:order:7"), ticket), nil)
		require.Equal(t, 200, res.status, string(res.body))
		assert.Equal(t, []any{"shop:order:7"}, res.json()["granted"])
		token := str(res.json()["streamToken"])
		client, _ := streamClaims(t, token)
		require.Equal(t, acmeID, client, "the stream is filed under the id ingest logs the push under")
		s := n.listen(token, "")
		s.greeting()

		w.ingestFor(n, "acme", "shop:order:7", map[string]any{"v": 1})
		f := s.nextEvent()
		assert.Contains(t, f, "event: order.updated")
		assert.Contains(t, f, `"data":{"v":1}`)
	})

	t.Run("bearer credentials and the ticket", func(t *testing.T) {
		tok, _ := w.bearer(who{scope: principal.ScopeClient, clients: []string{acmeID}})
		res := n.subscribe(withTickets(subscribeBody("shop:order:7"), ticket), bearerHeader(tok))
		require.Equal(t, 200, res.status, string(res.body))
		assert.Equal(t, []any{"shop:order:7"}, res.json()["granted"], "the ticket is the credentials' client")
		assert.Equal(t, []any{}, res.json()["denied"])
		s := n.listen(str(res.json()["streamToken"]), "")
		s.greeting()

		w.ingestFor(n, "acme", "shop:order:7", map[string]any{"v": 2})
		assert.Contains(t, s.nextEvent(), `"data":{"v":2}`)
	})

	t.Run("a ticket naming the id still works", func(t *testing.T) {
		byID, err := svc.TicketUnderRules(serviceContext(acmeID), "shop:order:7")
		require.NoError(t, err)
		res := n.subscribe(withTickets(subscribeBody("shop:order:7"), byID), nil)
		require.Equal(t, 200, res.status, string(res.body))
		client, _ := streamClaims(t, str(res.json()["streamToken"]))
		assert.Equal(t, acmeID, client)
	})

	t.Run("a client that does not exist grants nothing", func(t *testing.T) {
		unknown, err := svc.TicketUnderRules(serviceContext("nobody"), "shop:order:8")
		require.NoError(t, err)
		res := n.subscribe(withTickets(subscribeBody("shop:order:7", "shop:order:8"), ticket, unknown), nil)
		require.Equal(t, 200, res.status, string(res.body))
		assert.Equal(t, []any{"shop:order:7"}, res.json()["granted"])
		assert.Equal(t, []any{map[string]any{"topic": "shop:order:8", "code": "TICKET_INVALID"}}, res.json()["denied"])
	})
}

// An application without a service account (the world's applications have none): an identifier
// ticket is resolved, an id ticket is taken as it is (no existence check, as before the resolver),
// and an identifier that names no client is refused (push.ErrUnknownClient, the module's
// client-unknown).
func TestTicketClientsWithoutAServiceAccount(t *testing.T) {
	w := newWorld(t, "shop")
	var sa *string
	require.NoError(t, w.pool.QueryRow(t.Context(), `SELECT service_account_id FROM app_applications WHERE code = 'shop'`).Scan(&sa))
	require.Nil(t, sa, "the application has no service account")
	acmeID := tsid.Generate(tsid.Client)
	w.clientRow(acmeID, "acme")
	n := w.start()
	svc := w.frameworkService("shop", func(d *push.Declared) {
		d.Topic("shop:order:{id}", push.Requires("shop:order:view"))
	})
	w.syncService(n, svc)
	streamClient := func(ticket string) string {
		t.Helper()
		res := n.subscribe(withTickets(subscribeBody("shop:order:7"), ticket), nil)
		require.Equal(t, 200, res.status, string(res.body))
		c, _ := streamClaims(t, str(res.json()["streamToken"]))
		return c
	}
	mint := func(client, topic string) string {
		t.Helper()
		tk, err := svc.TicketUnderRules(serviceContext(client), topic)
		require.NoError(t, err)
		return tk
	}

	assert.Equal(t, acmeID, streamClient(mint("acme", "shop:order:7")), "the identifier is resolved")
	noRow := "clt_0NOCLIENTROW"
	assert.Equal(t, noRow, streamClient(mint(noRow, "shop:order:7")), "an id is taken as it is, without a lookup")

	unknown := mint("nobody", "shop:order:8")
	res := n.subscribe(withTickets(subscribeBody("shop:order:7", "shop:order:8"), mint("acme", "shop:order:7"), unknown), nil)
	require.Equal(t, 200, res.status, string(res.body))
	assert.Equal(t, []any{"shop:order:7"}, res.json()["granted"])
	assert.Equal(t, []any{map[string]any{"topic": "shop:order:8", "code": "TICKET_INVALID"}}, res.json()["denied"])
	_, err := NewTicketClients(client.NewRepository(w.pool)).ResolveClient(t.Context(), "shop", "nobody")
	assert.ErrorIs(t, err, push.ErrUnknownClient, "the module answers it client-unknown")
}
