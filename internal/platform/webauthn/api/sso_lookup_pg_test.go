//go:build integration

package api

import (
	"context"
	"encoding/json"
	"testing"

	"github.com/go-webauthn/webauthn/protocol"
	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/emaildomainmapping"
)

// A passkey can neither be registered nor used while it cannot be told whether
// the account belongs to an identity provider.
func TestPasskeyRefusedWhenTheSSOLookupFails(t *testing.T) {
	r := ssoRig(t, "ssodown")
	_, a := r.register(r.alice)
	ctx := context.Background()
	beginReq := &authenticateBeginInput{Body: AuthenticateBeginRequest{Email: "alice@ssodown.test"}}
	// A sign-in begun while the lookup works.
	begin, err := r.s.authenticateBegin(ctx, beginReq)
	require.NoError(t, err)
	opts, ok := begin.Body.Options.(*protocol.CredentialAssertion)
	require.True(t, ok)
	require.Len(t, opts.Response.AllowedCredentials, 1)
	real := opts.Response.AllowedCredentials[0].CredentialID

	down, err := pgxpool.New(ctx, "postgres://u:p@127.0.0.1:1/db?connect_timeout=2")
	require.NoError(t, err)
	t.Cleanup(down.Close)
	r.s.Mappings = emaildomainmapping.NewRepository(down)

	_, err = r.s.registerBegin(sessionCtx(r.alice), &registerBeginInput{})
	requireCode(t, err, "REPO")
	_, err = r.s.registerComplete(sessionCtx(r.alice), &registerCompleteInput{
		Body: RegisterCompleteRequest{StateID: "x", Name: new("my key"), Credential: json.RawMessage(`{}`)},
	})
	requireCode(t, err, "REPO")

	// Completing it with a valid assertion yields no session.
	out, err := r.s.authenticateComplete(ctx, &authenticateCompleteInput{Body: AuthenticateCompleteRequest{
		StateID:    begin.Body.StateID,
		Credential: a.AssertWithCounter(opts.Response.Challenge.String(), origin, rpID, []byte(r.alice.ID), 5),
	}})
	requireCode(t, err, "REPO")
	require.Nil(t, out)

	// A new begin does not offer the account's credential.
	begin, err = r.s.authenticateBegin(ctx, beginReq)
	require.NoError(t, err)
	offered, err := json.Marshal(begin.Body.Options)
	require.NoError(t, err)
	require.NotContains(t, string(offered), real.String())
}
