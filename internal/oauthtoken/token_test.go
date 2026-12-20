package oauthtoken

import (
	"context"
	"net/http"
	"net/http/httptest"
	"net/url"
	"strconv"
	"testing"
	"time"
)

func itoa(i int) string { return strconv.Itoa(i) }

func TestTokenManagerCachesAndRefreshesBeforeExpiry(t *testing.T) {
	var hits int
	var lastForm url.Values
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		hits++
		_ = r.ParseForm()
		lastForm = r.PostForm
		w.Header().Set("Content-Type", "application/json")
		// Short TTL so the refresh-before-expiry path is exercised by the clock.
		_, _ = w.Write([]byte(`{"access_token":"tok-` + itoa(hits) + `","token_type":"Bearer","expires_in":3600}`))
	}))
	defer srv.Close()

	tm := New(srv.URL, "cid", "csecret", srv.Client())
	clock := time.Unix(1_700_000_000, 0)
	tm.now = func() time.Time { return clock }

	// First call fetches.
	got, err := tm.Token(context.Background())
	if err != nil {
		t.Fatalf("Token: %v", err)
	}
	if got != "tok-1" || hits != 1 {
		t.Fatalf("first call: got=%q hits=%d, want tok-1/1", got, hits)
	}
	// The grant must be a form-encoded client_credentials request.
	if lastForm.Get("grant_type") != "client_credentials" || lastForm.Get("client_id") != "cid" || lastForm.Get("client_secret") != "csecret" {
		t.Fatalf("unexpected token request form: %v", lastForm)
	}

	// Second call within validity reuses the cache.
	got, _ = tm.Token(context.Background())
	if got != "tok-1" || hits != 1 {
		t.Fatalf("cached call: got=%q hits=%d, want tok-1/1 (no refetch)", got, hits)
	}

	// Advance to within the 60s refresh buffer of expiry → must refetch.
	clock = clock.Add(3600*time.Second - 30*time.Second)
	got, _ = tm.Token(context.Background())
	if got != "tok-2" || hits != 2 {
		t.Fatalf("refresh call: got=%q hits=%d, want tok-2/2", got, hits)
	}
}

func TestTokenManagerErrorsOnNon2xx(t *testing.T) {
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		w.WriteHeader(http.StatusUnauthorized)
		_, _ = w.Write([]byte(`{"error":"invalid_client"}`))
	}))
	defer srv.Close()

	tm := New(srv.URL, "cid", "bad", srv.Client())
	if _, err := tm.Token(context.Background()); err == nil {
		t.Fatal("expected error on 401 token response, got nil")
	}
}

// Invalidate exists for the caller that has just been told its token is not
// accepted: the next call must mint rather than serve the cached token it was
// about to be rejected for again.
func TestInvalidateForcesAFreshMint(t *testing.T) {
	var hits int
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		hits++
		w.Header().Set("Content-Type", "application/json")
		_, _ = w.Write([]byte(`{"access_token":"tok-` + itoa(hits) + `","token_type":"Bearer","expires_in":3600}`))
	}))
	defer srv.Close()

	tm := New(srv.URL, "cid", "csecret", srv.Client())
	first, err := tm.Token(context.Background())
	if err != nil {
		t.Fatalf("Token: %v", err)
	}
	if again, _ := tm.Token(context.Background()); again != first || hits != 1 {
		t.Fatalf("a valid cached token must be reused: got=%q hits=%d", again, hits)
	}

	tm.Invalidate()
	next, _ := tm.Token(context.Background())
	if next == first || hits != 2 {
		t.Fatalf("after Invalidate the next call must mint: got=%q hits=%d", next, hits)
	}
}

func TestNewDefaultsTimeoutAndRejectsOversizedBody(t *testing.T) {
	defaultTM := New("https://example.com", "cid", "csecret", nil)
	if defaultTM.httpClient == http.DefaultClient || defaultTM.httpClient.Timeout <= 0 {
		t.Fatalf("New(..., nil) must use a dedicated client with positive Timeout, got %+v", defaultTM.httpClient)
	}

	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		w.Header().Set("Content-Type", "application/json")
		buf := make([]byte, maxTokenResponseLen+128)
		for i := range buf {
			buf[i] = 'a'
		}
		_, _ = w.Write(buf)
	}))
	defer srv.Close()

	tm := New(srv.URL, "cid", "csecret", srv.Client())
	if _, err := tm.Token(context.Background()); err == nil {
		t.Fatal("expected error on oversized token response, got nil")
	}
}

func TestSingleflightWaitIsContextCancellableWithoutAbortingSibling(t *testing.T) {
	started := make(chan struct{})
	release := make(chan struct{})
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		select {
		case <-started:
		default:
			close(started)
		}
		<-release
		w.Header().Set("Content-Type", "application/json")
		_, _ = w.Write([]byte(`{"access_token":"shared-tok","token_type":"Bearer","expires_in":3600}`))
	}))
	defer srv.Close()

	tm := New(srv.URL, "cid", "csecret", srv.Client())

	ctx1, cancel1 := context.WithCancel(context.Background())
	errCh1 := make(chan error, 1)
	go func() {
		_, err := tm.Token(ctx1)
		errCh1 <- err
	}()

	<-started

	type res struct {
		tok string
		err error
	}
	resCh2 := make(chan res, 1)
	go func() {
		tok, err := tm.Token(context.Background())
		resCh2 <- res{tok, err}
	}()

	// Cancel caller 1 while the token request is still in flight.
	cancel1()
	if err := <-errCh1; err == nil {
		t.Fatal("cancelled caller must return context error immediately")
	}

	// Release the upstream response: sibling caller 2 must still succeed.
	close(release)
	r2 := <-resCh2
	if r2.err != nil || r2.tok != "shared-tok" {
		t.Fatalf("sibling caller failed after first caller cancelled: tok=%q err=%v", r2.tok, r2.err)
	}
}
