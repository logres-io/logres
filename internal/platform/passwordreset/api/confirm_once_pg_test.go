//go:build integration

package api

import (
	"bytes"
	"context"
	"encoding/json"
	"fmt"
	"net/http"
	"net/http/httptest"
	"sync"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/auth/passwordhash"
	"github.com/logres-io/logres/internal/platform/client"
	clientops "github.com/logres-io/logres/internal/platform/client/operations"
	"github.com/logres-io/logres/internal/platform/passwordreset"
	"github.com/logres-io/logres/internal/platform/portalidentity"
	"github.com/logres-io/logres/internal/platform/principal"
	principalops "github.com/logres-io/logres/internal/platform/principal/operations"
	"github.com/logres-io/logres/internal/testpg"
)

// confirmAtOnce presents one token n times at the same moment, each with its
// own password, and returns the password that won. Exactly one may.
func confirmAtOnce(t *testing.T, s *State, subject string, n int) string {
	t.Helper()
	raw, err := generateRawToken()
	require.NoError(t, err)
	require.NoError(t, s.Tokens.Insert(context.Background(),
		passwordreset.New(subject, hashToken(raw), time.Now().UTC().Add(15*time.Minute))))

	password := func(i int) string { return fmt.Sprintf("entirely-unrelated-%d-9481!", i) }
	confirm := func(i int) *httptest.ResponseRecorder {
		body, _ := json.Marshal(map[string]string{"token": raw, "password": password(i)})
		rec := httptest.NewRecorder()
		s.confirmReset(rec, httptest.NewRequest(http.MethodPost, "/auth/password-reset/confirm", bytes.NewReader(body)))
		return rec
	}

	recs := make([]*httptest.ResponseRecorder, n)
	start := make(chan struct{})
	var wg sync.WaitGroup
	for i := range n {
		wg.Go(func() {
			<-start
			recs[i] = confirm(i)
		})
	}
	close(start)
	wg.Wait()

	won := []int{}
	for i, rec := range recs {
		if rec.Code == http.StatusOK {
			won = append(won, i)
			continue
		}
		assert.Equal(t, http.StatusBadRequest, rec.Code, rec.Body.String())
		assert.Contains(t, rec.Body.String(), "INVALID_TOKEN")
	}
	require.Len(t, won, 1, "one link sets one password")

	late := confirm(n)
	assert.Equal(t, http.StatusBadRequest, late.Code, late.Body.String())
	assert.Contains(t, late.Body.String(), "INVALID_TOKEN")
	return password(won[0])
}

func TestConfirmReset_OneTokenSetsOnePassword(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	principals := principal.NewRepository(pool)
	uow := testpg.NewUoW(t)
	user, err := usecaseop.Run(testpg.AnchorCtx(), uow, principalops.CreateUser(principals),
		principalops.CreateCommand{Email: "confirm-once@example.com", Scope: "ANCHOR"}, testpg.TestEC())
	require.NoError(t, err)
	s := &State{Tokens: passwordreset.NewRepository(pool), Principals: principals, UoW: uow}

	won := confirmAtOnce(t, s, string(user.UserID), 8)

	p, err := principals.FindByID(ctx, ids.PrincipalID(user.UserID))
	require.NoError(t, err)
	require.NotNil(t, p.UserIdentity.PasswordHash)
	assert.NoError(t, passwordhash.VerifyContext(ctx, won, *p.UserIdentity.PasswordHash), "the stored password is the accepted one")
	var events int
	require.NoError(t, pool.QueryRow(ctx,
		`SELECT count(*) FROM aud_logs WHERE entity_id = $1 AND operation LIKE 'ResetPassword%'`, string(user.UserID)).Scan(&events))
	assert.Equal(t, 1, events, "one reset in the audit log")

	// A password the policy refuses does not cost the user their link.
	raw, err := generateRawToken()
	require.NoError(t, err)
	require.NoError(t, s.Tokens.Insert(ctx,
		passwordreset.New(string(user.UserID), hashToken(raw), time.Now().UTC().Add(15*time.Minute))))
	for _, step := range []struct {
		password string
		status   int
	}{{"confirm-once@example.com", http.StatusBadRequest}, {"another-unrelated-7315!", http.StatusOK}} {
		body, _ := json.Marshal(map[string]string{"token": raw, "password": step.password})
		rec := httptest.NewRecorder()
		s.confirmReset(rec, httptest.NewRequest(http.MethodPost, "/auth/password-reset/confirm", bytes.NewReader(body)))
		assert.Equal(t, step.status, rec.Code, rec.Body.String())
	}
}

func TestConfirmPortalReset_OneTokenSetsOnePassword(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	clients := client.NewRepository(pool)
	identities := portalidentity.NewRepository(pool)
	uow := testpg.NewUoW(t)
	c, err := usecaseop.Run(ctx, uow, clientops.CreateClient(clients),
		clientops.CreateCommand{Name: "Confirm Once Co", Identifier: "confirm-once-co"}, testpg.TestEC())
	require.NoError(t, err)
	name := "Ada Okafor"
	ident, err := usecaseop.Run(ctx, uow, portalidentity.Ensure(identities, clients, nil),
		portalidentity.EnsureCommand{ClientID: c.ClientID, Email: "ada@confirmonce.test", Name: &name, Source: "INVITE"}, testpg.TestEC())
	require.NoError(t, err)
	s := &State{Tokens: passwordreset.NewRepository(pool), PortalIdentities: identities, UoW: uow}

	won := confirmAtOnce(t, s, ident.IdentityID, 8)

	got, err := identities.FindByID(ctx, ident.IdentityID)
	require.NoError(t, err)
	require.NotNil(t, got.PasswordHash)
	assert.NoError(t, passwordhash.VerifyContext(ctx, won, *got.PasswordHash), "the stored password is the accepted one")
}
