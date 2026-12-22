package auth

import (
	"context"
	"encoding/json"
	"fmt"
	"io"
	"net/http"
	"strings"
	"sync"
	"time"

	"github.com/jwx-go/jwkfetch/v4"
	"github.com/lestrrat-go/httprc/v3"
	"github.com/lestrrat-go/jwx/v4/jwk"
	"github.com/lestrrat-go/jwx/v4/jws"
	"github.com/lestrrat-go/jwx/v4/jwt"
)

// TokenValidatorConfig configures a TokenValidator. IssuerURL and
// Audience are required; everything else has a sensible default.
type TokenValidatorConfig struct {
	// IssuerURL is the FlowCatalyst OIDC server (e.g. https://auth.flowcatalyst.io).
	IssuerURL string
	// Audience is your application's expected aud claim. Defaults to "flowcatalyst".
	Audience string
	// RequireAPIToken restricts accepted tokens to those explicitly carrying
	// token_use == "api", rejecting "identity" tokens (minted when apiAccess is
	// disabled) and legacy marker-less tokens (""). Defaults to false.
	RequireAPIToken bool
	// JWKSRefreshInterval is how often jwx checks for key rotation.
	// Defaults to 1 hour.
	JWKSRefreshInterval time.Duration
	// ClockSkew is the acceptable difference for exp/nbf checks.
	// Defaults to 60s.
	ClockSkew time.Duration
	// HTTPClient is the transport used for discovery + JWKS fetch.
	// Defaults to a 15-second-timeout client.
	HTTPClient *http.Client
	// Now is the clock for exp/nbf checks. Defaults to time.Now; tests set it.
	Now func() time.Time
}

// TokenValidator verifies platform access tokens against a JWKS fetched via
// OIDC discovery. Accepted signing algorithms: RS256, EdDSA and ML-DSA-65
// (FIPS 204, RFC 9964); the algorithm comes from the matching JWK and must also
// be on that list, so HS*, ES*, PS* and "none" are refused whatever the key set
// holds.
type TokenValidator struct {
	cfg   TokenValidatorConfig
	cache *JwksCache

	mu         sync.Mutex
	jwksURL    string
	registered bool
}

// NewTokenValidator builds a TokenValidator. The first call to Validate
// performs OIDC discovery to find the JWKS URL.
func NewTokenValidator(cfg TokenValidatorConfig) *TokenValidator {
	if cfg.Audience == "" {
		cfg.Audience = "flowcatalyst"
	}
	if cfg.JWKSRefreshInterval == 0 {
		cfg.JWKSRefreshInterval = time.Hour
	}
	if cfg.ClockSkew == 0 {
		cfg.ClockSkew = 60 * time.Second
	}
	if cfg.HTTPClient == nil {
		cfg.HTTPClient = defaultHTTPClient()
	}
	cfg.IssuerURL = strings.TrimRight(cfg.IssuerURL, "/")
	return &TokenValidator{
		cfg:   cfg,
		cache: NewJwksCache(cfg.HTTPClient, cfg.JWKSRefreshInterval),
	}
}

// Validate verifies signature, issuer, audience, and exp/nbf claims. The token
// must be spelled exactly as issued (docs/wire-contract.md, "Token spelling"):
// canonical base64url in every segment, with no padding, line breaks or
// surrounding whitespace.
func (v *TokenValidator) Validate(ctx context.Context, token string) (*AuthContext, error) {
	// jwx decodes leniently on this path ('=' padding, the standard alphabet,
	// CR/LF, nonzero spare bits), so the text is checked first.
	if err := checkSpelling(token); err != nil {
		return nil, err
	}
	kid, aerr := checkAlgorithm(token)
	if aerr != nil {
		return nil, aerr
	}
	jwksURL, err := v.ensureRegistered(ctx)
	if err != nil {
		return nil, err
	}
	set, err := v.cache.getForKid(ctx, jwksURL, kid)
	if err != nil {
		return nil, newErr(KindDiscovery, "fetch JWKS: "+err.Error())
	}
	opts := []jwt.ParseOption{
		// A token that names a kid is verified by that key only; a kid-less
		// token is tried against the whole set (older issuers).
		jwt.WithKeySet(set, jws.WithRequireKid(kid != "")),
		jwt.WithIssuer(v.cfg.IssuerURL),
		jwt.WithAudience(v.cfg.Audience),
		jwt.WithAcceptableSkew(v.cfg.ClockSkew),
	}
	if v.cfg.Now != nil {
		opts = append(opts, jwt.WithClock(jwt.ClockFunc(v.cfg.Now)))
	}
	_, err = jwt.ParseString(token, opts...)
	if err != nil {
		return nil, mapJWXError(err)
	}
	claims, derr := decodeAccessTokenClaims(token)
	if derr != nil {
		return nil, derr
	}
	if err := validateAccessTokenUse(claims, v.cfg.RequireAPIToken); err != nil {
		return nil, err
	}
	return NewAuthContext(claims, token), nil
}

// ValidateBearer strips the "Bearer " prefix and calls Validate.
func (v *TokenValidator) ValidateBearer(ctx context.Context, authHeader string) (*AuthContext, error) {
	token, err := stripBearer(authHeader)
	if err != nil {
		return nil, err
	}
	return v.Validate(ctx, token)
}

// RefreshJWKS forces an immediate re-fetch of the JWKS, useful after a
// known key rotation. Subsequent Validate calls will see the new keys.
func (v *TokenValidator) RefreshJWKS(ctx context.Context) error {
	jwksURL, err := v.ensureRegistered(ctx)
	if err != nil {
		return err
	}
	return v.cache.Refresh(ctx, jwksURL)
}

func (v *TokenValidator) ensureRegistered(ctx context.Context) (string, error) {
	if err := ctx.Err(); err != nil {
		return "", newErr(KindDiscovery, err.Error())
	}
	v.mu.Lock()
	defer v.mu.Unlock()
	if v.registered {
		return v.jwksURL, nil
	}
	if err := ctx.Err(); err != nil {
		return "", newErr(KindDiscovery, err.Error())
	}
	discCtx, cancel := context.WithTimeout(context.WithoutCancel(ctx), 15*time.Second)
	defer cancel()
	url, err := discoverJWKSURL(discCtx, v.cfg.HTTPClient, v.cfg.IssuerURL)
	if err != nil {
		return "", err
	}
	if err := v.cache.Register(url); err != nil {
		return "", newErr(KindDiscovery, "register JWKS URL: "+err.Error())
	}
	v.jwksURL = url
	v.registered = true
	if err := ctx.Err(); err != nil {
		return "", newErr(KindDiscovery, err.Error())
	}
	return v.jwksURL, nil
}

// JwksCache wraps jwx's jwkfetch.Cache so callers don't have to deal with
// the underlying lifetime context.
type JwksCache struct {
	once       sync.Once
	inner      *jwkfetch.Cache
	initErr    error
	rwInt      time.Duration
	httpClient *http.Client

	mu           sync.Mutex
	fetches      map[string]*jwksFetch // the latest on-demand fetch of each URL
	refetchEvery time.Duration         // jwksRefetchInterval unless a test sets it
}

// jwksFetch is one on-demand fetch of a key set, shared by every caller that
// needs it. err and finished are written before done is closed.
type jwksFetch struct {
	done     chan struct{}
	err      error
	finished time.Time
}

// jwksRefetchInterval is the shortest time between two on-demand fetches of one
// URL: a token that names an unknown key id, or a key set not yet fetched,
// causes at most one request in this long, however many tokens arrive.
const (
	jwksRefetchInterval = 5 * time.Second
	jwksFetchTimeout    = 15 * time.Second
)

// NewJwksCache builds a cache with the given refresh interval.
func NewJwksCache(httpClient *http.Client, refreshInterval time.Duration) *JwksCache {
	// The cache wants a context that bounds its lifetime; we use
	// context.Background so the cache lives for the process lifetime.
	// Callers that need finer control can build the underlying cache
	// themselves and wrap it.
	if httpClient == nil {
		httpClient = defaultHTTPClient()
	}
	return &JwksCache{rwInt: refreshInterval, httpClient: httpClient}
}

// init starts the underlying cache on first use (NewJwksCache has no error return).
func (c *JwksCache) init() error {
	c.once.Do(func() {
		hc := c.httpClient
		if hc == nil {
			hc = defaultHTTPClient()
		}
		c.inner, c.initErr = jwkfetch.NewCache(
			context.Background(),
			httprc.NewClient(httprc.WithHTTPClient(hc)),
			jwkfetch.WithHTTPClient(hc),
		)
	})
	return c.initErr
}

// Register adds a JWKS URL to the cache with auto-refresh. It does not wait
// for keys: the cache starts a fetch in the background, and the first Get (or
// Refresh) makes one of its own so that the caller sees its error.
func (c *JwksCache) Register(url string) error {
	if err := c.init(); err != nil {
		return err
	}
	return c.inner.Register(
		context.Background(),
		url,
		jwkfetch.WithWaitReady(false),
		jwkfetch.WithMinInterval(c.rwInt),
		jwkfetch.WithConstantInterval(c.rwInt),
	)
}

// Get returns the current key set for the URL, fetching it if there is none
// yet. A failed fetch is tried again by a later Get, after a short wait.
func (c *JwksCache) Get(ctx context.Context, url string) (jwk.Set, error) {
	return c.getForKid(ctx, url, "")
}

// getForKid is Get that also fetches again when kid is not in the cached set, so
// that a key rotated in without notice is picked up before the next periodic
// refresh. The fetch is rate limited (jwksRefetchInterval); a set that still
// lacks the key id is returned as it is, for verification to refuse.
func (c *JwksCache) getForKid(ctx context.Context, url, kid string) (jwk.Set, error) {
	if err := c.init(); err != nil {
		return nil, err
	}
	set, err := c.inner.Lookup(ctx, url)
	if err == nil {
		if kid == "" {
			return set, nil
		}
		if _, ok := set.LookupKeyID(kid); ok {
			return set, nil
		}
	}
	fetchErr := c.fetchShared(ctx, url)
	set, err = c.inner.Lookup(ctx, url)
	if err != nil && fetchErr != nil {
		return nil, fetchErr
	}
	return set, err
}

// fetchShared fetches url's key set, or joins the fetch already in flight. A
// fetch that finished less than the rate limit ago stands for this call.
func (c *JwksCache) fetchShared(ctx context.Context, url string) error {
	c.mu.Lock()
	f := c.fetches[url]
	if f != nil {
		every := c.refetchEvery
		if every == 0 {
			every = jwksRefetchInterval
		}
		select {
		case <-f.done:
			if time.Since(f.finished) >= every {
				f = nil
			}
		default:
		}
	}
	if f == nil {
		f = &jwksFetch{done: make(chan struct{})}
		if c.fetches == nil {
			c.fetches = map[string]*jwksFetch{}
		}
		c.fetches[url] = f
		// Not the caller's context: other callers wait for this fetch too.
		fetchCtx, cancel := context.WithTimeout(context.WithoutCancel(ctx), jwksFetchTimeout)
		go func() {
			defer cancel()
			_, f.err = c.inner.Refresh(fetchCtx, url)
			f.finished = time.Now()
			close(f.done)
		}()
	}
	c.mu.Unlock()
	select {
	case <-f.done:
		return f.err
	case <-ctx.Done():
		return ctx.Err()
	}
}

// Refresh forces a re-fetch for the URL.
func (c *JwksCache) Refresh(ctx context.Context, url string) error {
	if err := c.init(); err != nil {
		return err
	}
	_, err := c.inner.Refresh(ctx, url)
	return err
}

// discoveryDoc is the subset of OIDC discovery we need.
type discoveryDoc struct {
	JwksURI string `json:"jwks_uri"`
	Issuer  string `json:"issuer,omitempty"`
}

// discoverJWKSURL fetches /.well-known/openid-configuration and returns
// the jwks_uri.
func discoverJWKSURL(ctx context.Context, httpClient *http.Client, issuerURL string) (string, error) {
	url := strings.TrimRight(issuerURL, "/") + "/.well-known/openid-configuration"
	req, err := http.NewRequestWithContext(ctx, http.MethodGet, url, nil)
	if err != nil {
		return "", newErr(KindDiscovery, err.Error())
	}
	req.Header.Set("Accept", "application/json")
	resp, err := httpClient.Do(req)
	if err != nil {
		return "", newErr(KindDiscovery, fmt.Sprintf("GET %s: %s", url, err))
	}
	defer resp.Body.Close()
	if resp.StatusCode < 200 || resp.StatusCode >= 300 {
		_, _ = io.Copy(io.Discard, io.LimitReader(resp.Body, 4096))
		return "", newErr(KindDiscovery, fmt.Sprintf("GET %s: HTTP %d", url, resp.StatusCode))
	}
	var doc discoveryDoc
	if err := json.NewDecoder(io.LimitReader(resp.Body, 1<<20)).Decode(&doc); err != nil {
		return "", newErr(KindDiscovery, "parse discovery doc: "+err.Error())
	}
	_, _ = io.Copy(io.Discard, io.LimitReader(resp.Body, 4096))
	if doc.JwksURI == "" {
		return "", newErr(KindDiscovery, "discovery doc missing jwks_uri")
	}
	return doc.JwksURI, nil
}
