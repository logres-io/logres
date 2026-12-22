package auth_test

import (
	"context"
	"net/http"
	"net/http/httptest"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/auth"
)

const refetchPause = 50 * time.Millisecond

func newTestValidator(idp *rotatingIDP, every time.Duration) *auth.TokenValidator {
	v := auth.NewTokenValidator(auth.TokenValidatorConfig{IssuerURL: idp.issuer, Audience: "my-app"})
	v.SetRefetchInterval(every)
	return v
}

// The platform is restarting when the first token arrives: the validator must
// recover soon after it is back, not at the next periodic refresh.
func TestTokenValidatorRecoversFromAFailedFirstFetch(t *testing.T) {
	priv, pub := newKeyPair(t, "k1")
	idp := newRotatingIDP(t, pub)
	idp.jwksFails.Store(true)
	v := newTestValidator(idp, refetchPause)
	tok := idp.mint(t, priv, nil)

	_, err := v.Validate(context.Background(), tok)
	require.ErrorIs(t, err, auth.ErrDiscovery)
	time.Sleep(4 * refetchPause) // the background fetch of registration has failed too

	idp.jwksFails.Store(false)
	_, err = v.Validate(context.Background(), tok)
	require.NoError(t, err)
}

// While the endpoint is down, tokens do not each cause a request to it.
func TestTokenValidatorRateLimitsFailingFetches(t *testing.T) {
	priv, pub := newKeyPair(t, "k1")
	idp := newRotatingIDP(t, pub)
	idp.jwksFails.Store(true)
	v := newTestValidator(idp, time.Hour)
	tok := idp.mint(t, priv, nil)

	for range 20 {
		_, err := v.Validate(context.Background(), tok)
		require.ErrorIs(t, err, auth.ErrDiscovery)
	}
	time.Sleep(4 * refetchPause)
	assert.LessOrEqual(t, idp.jwksHits.Load(), int32(2), "registration's fetch and one on demand")
}

// A key rotated in with no notice is fetched when a token names it.
func TestTokenValidatorRefetchesForAnUnknownKeyID(t *testing.T) {
	priv, pub := newKeyPair(t, "k1")
	newPriv, newPub := newKeyPair(t, "k2")
	idp := newRotatingIDP(t, pub)
	v := newTestValidator(idp, refetchPause)
	_, err := v.Validate(context.Background(), idp.mint(t, priv, nil))
	require.NoError(t, err)

	idp.setKeys(t, pub, newPub)
	time.Sleep(4 * refetchPause)
	_, err = v.Validate(context.Background(), idp.mint(t, newPriv, nil))
	require.NoError(t, err)
}

// Key ids are chosen by whoever sends the token.
func TestTokenValidatorRateLimitsUnknownKeyIDs(t *testing.T) {
	priv, pub := newKeyPair(t, "k1")
	stranger, _ := newKeyPair(t, "nobody")
	idp := newRotatingIDP(t, pub)
	v := newTestValidator(idp, time.Hour)
	_, err := v.Validate(context.Background(), idp.mint(t, priv, nil))
	require.NoError(t, err)
	time.Sleep(4 * refetchPause)
	before := idp.jwksHits.Load()

	tok := idp.mint(t, stranger, nil)
	var wg sync.WaitGroup
	for range 50 {
		wg.Go(func() {
			_, err := v.Validate(context.Background(), tok)
			assert.ErrorIs(t, err, auth.ErrInvalidToken)
		})
	}
	wg.Wait()
	assert.LessOrEqual(t, idp.jwksHits.Load()-before, int32(1))
}

// Concurrent callers waiting for the key set share one fetch, and one caller
// giving up does not cancel it for the others.
func TestTokenValidatorSharesTheFetch(t *testing.T) {
	priv, pub := newKeyPair(t, "k1")
	idp := newRotatingIDP(t, pub)
	release := make(chan struct{})
	var held atomic.Int32
	inner := idp.srv.Config.Handler
	idp.srv.Config.Handler = http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		if r.URL.Path == "/jwks" {
			held.Add(1)
			<-release
		}
		inner.ServeHTTP(w, r)
	})
	v := newTestValidator(idp, time.Hour)
	tok := idp.mint(t, priv, nil)

	impatient, cancel := context.WithCancel(context.Background())
	gaveUp := make(chan error, 1)
	go func() {
		_, err := v.Validate(impatient, tok)
		gaveUp <- err
	}()
	require.Eventually(t, func() bool { return held.Load() > 0 }, 5*time.Second, time.Millisecond)
	var wg sync.WaitGroup
	for range 20 {
		wg.Go(func() {
			_, err := v.Validate(context.Background(), tok)
			assert.NoError(t, err)
		})
	}
	time.Sleep(4 * refetchPause)
	cancel()
	require.Error(t, <-gaveUp)
	close(release)
	wg.Wait()
	assert.LessOrEqual(t, held.Load(), int32(2), "registration's fetch and one shared")
}

func TestFieldVerifierRecoversFromAFailedFirstFetch(t *testing.T) {
	issuer, appCode, jwks, cases := loadFixtures(t)
	var down atomic.Bool
	down.Store(true)
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		if down.Load() {
			http.Error(w, "restarting", http.StatusBadGateway)
			return
		}
		_, _ = w.Write(jwks)
	}))
	t.Cleanup(srv.Close)
	var valid fixtureCase
	for _, c := range cases {
		if c.Name == "valid" {
			valid = c
		}
	}
	now, err := time.Parse(time.RFC3339, valid.Now)
	require.NoError(t, err)
	v := auth.NewFieldTokenVerifier(auth.FieldTokenVerifierConfig{
		Issuer: issuer, AppCode: appCode, JWKSURL: srv.URL, Now: func() time.Time { return now },
	})
	v.SetRefetchInterval(refetchPause)
	verify := func() error {
		_, err := v.Verify(context.Background(), "DPoP "+valid.AccessToken, valid.DPoPProof, valid.Method, valid.URL)
		return err
	}
	require.ErrorIs(t, verify(), auth.ErrDiscovery)
	time.Sleep(4 * refetchPause)
	down.Store(false)
	require.NoError(t, verify())
}
