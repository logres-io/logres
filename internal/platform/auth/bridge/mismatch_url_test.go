package bridge

import (
	"net/url"
	"testing"
)

func TestBuildMismatchLoginURLPreservesReturnChain(t *testing.T) {
	t.Run("preserves full OAuth round-trip params", func(t *testing.T) {
		s := &OIDCLoginState{
			OAuthClientID:            new("app_1"),
			OAuthRedirectURI:         new("https://app.example/auth/callback"),
			OAuthScope:               new("openid profile email"),
			OAuthState:               new("state_abc"),
			OAuthCodeChallenge:       new("cc_123"),
			OAuthCodeChallengeMethod: new("S256"),
			OAuthNonce:               new("nonce_xyz"),
			OAuthResource:            new("https://api.example"),
		}
		got := buildMismatchLoginURL(s)
		u, err := url.Parse(got)
		if err != nil {
			t.Fatalf("parse %q: %v", got, err)
		}
		if u.Path != "/ui/auth/login" {
			t.Fatalf("path = %q, want /ui/auth/login", u.Path)
		}
		q := u.Query()
		for k, want := range map[string]string{
			"oauth":                 "true",
			"response_type":         "code",
			"client_id":             "app_1",
			"redirect_uri":          "https://app.example/auth/callback",
			"scope":                 "openid profile email",
			"state":                 "state_abc",
			"code_challenge":        "cc_123",
			"code_challenge_method": "S256",
			"nonce":                 "nonce_xyz",
			"resource":              "https://api.example",
		} {
			if q.Get(k) != want {
				t.Errorf("%s = %q, want %q", k, q.Get(k), want)
			}
		}
	})

	t.Run("preserves interaction uid", func(t *testing.T) {
		s := &OIDCLoginState{InteractionUID: new("int_99")}
		if got := buildMismatchLoginURL(s); got != "/ui/auth/login?interaction=int_99" {
			t.Errorf("got %q", got)
		}
	})

	t.Run("preserves direct console redirect wrapped in /ui/auth/callback", func(t *testing.T) {
		s := &OIDCLoginState{
			ReturnURL: new("/ui/auth/callback?redirect=%2Fui%2Fusers%3Fpage%3D2"),
		}
		got := buildMismatchLoginURL(s)
		u, err := url.Parse(got)
		if err != nil {
			t.Fatalf("parse %q: %v", got, err)
		}
		if u.Path != "/ui/auth/login" || u.Query().Get("redirect") != "/ui/users?page=2" {
			t.Errorf("got %q, want /ui/auth/login with redirect=/ui/users?page=2", got)
		}
	})

	t.Run("preserves direct /ui path ReturnURL", func(t *testing.T) {
		s := &OIDCLoginState{ReturnURL: new("/ui/clients/clt_1?tab=settings")}
		u, _ := url.Parse(buildMismatchLoginURL(s))
		if u.Query().Get("redirect") != "/ui/clients/clt_1?tab=settings" {
			t.Errorf("got %q", u.String())
		}
	})

	t.Run("drops unsafe or non-ui return urls", func(t *testing.T) {
		for _, bad := range []string{
			"https://evil.example/ui/users",
			"//evil.example/ui/users",
			"/ui/auth/login",
			"/ui/auth/callback?redirect=https%3A%2F%2Fevil.example",
			"/dashboard",
		} {
			s := &OIDCLoginState{ReturnURL: new(bad)}
			if got := buildMismatchLoginURL(s); got != "/ui/auth/login" {
				t.Errorf("bad ReturnURL %q produced %q, want /ui/auth/login", bad, got)
			}
		}
	})
}

func TestBuildAuthorizeRedirectPreservesStateAndOmitsPrompt(t *testing.T) {
	s := &OIDCLoginState{
		OAuthClientID:            new("app_1"),
		OAuthRedirectURI:         new("https://app.example/cb"),
		OAuthScope:               new("openid email"),
		OAuthState:               new("st_42"),
		OAuthCodeChallenge:       new("cc"),
		OAuthCodeChallengeMethod: new("S256"),
		OAuthNonce:               new("n1"),
	}
	u, err := url.Parse(buildAuthorizeRedirect(s))
	if err != nil {
		t.Fatalf("parse: %v", err)
	}
	if u.Path != "/oauth/authorize" {
		t.Fatalf("path = %q", u.Path)
	}
	q := u.Query()
	if q.Get("state") != "st_42" || q.Get("client_id") != "app_1" || q.Get("nonce") != "n1" {
		t.Errorf("missing expected OAuth params: %s", u.String())
	}
	if q.Has("prompt") || q.Has("login_hint") {
		t.Errorf("buildAuthorizeRedirect must omit prompt and login_hint to prevent loops: %s", u.String())
	}
}

func TestIdentityMatchesRequested(t *testing.T) {
	cases := []struct {
		name                     string
		expected                 *string
		email, preferredUsername string
		want                     bool
	}{
		{"no requested email always matches", nil, "bob@x.example", "", true},
		{"empty requested email always matches", new(""), "bob@x.example", "", true},
		{"email matches case-insensitively", new("alice@x.example"), "Alice@X.example", "", true},
		{"preferred_username (UPN) matches when mail differs", new("alice.smith@x.example"), "alices@x.example", "Alice.Smith@x.example", true},
		{"neither claim matches", new("alice@x.example"), "bob@x.example", "bob@x.example", false},
		{"empty preferred_username does not match", new("alice@x.example"), "bob@x.example", "", false},
	}
	for _, tc := range cases {
		t.Run(tc.name, func(t *testing.T) {
			if got := identityMatchesRequested(tc.expected, tc.email, tc.preferredUsername); got != tc.want {
				t.Fatalf("identityMatchesRequested(%v, %q, %q) = %v, want %v", tc.expected, tc.email, tc.preferredUsername, got, tc.want)
			}
		})
	}
}

func TestRawClaimString(t *testing.T) {
	cases := map[string]string{
		``:                   "",
		`null`:               "",
		`"MauricoM@x.co.za"`: "MauricoM@x.co.za",
		`123`:                "123",
		`["a","b"]`:          `["a","b"]`,
	}
	for in, want := range cases {
		if got := rawClaimString([]byte(in)); got != want {
			t.Errorf("rawClaimString(%q) = %q, want %q", in, got, want)
		}
	}
}
