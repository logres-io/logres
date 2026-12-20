package runner

import (
	"context"
	"crypto/tls"
	"errors"
	"net/http"
	"net/http/httptest"
	"net/url"
	"testing"
	"time"

	"github.com/logres-io/go-sdk/webhook"
	"github.com/logres-io/logres/internal/netguard"
)

func TestVerifyWebhookAcceptsCanonicalAndLegacyHeaders(t *testing.T) {
	const whSecret = "whsec_test_secret_123456"
	body := []byte(`{"event":"order.created"}`)
	ts := time.Now().UTC().Format("2006-01-02T15:04:05.000Z")
	sig := webhook.NewValidator(whSecret).ComputeSignature(ts, body)

	// Canonical X-Logres-* headers.
	reqCanonical := httptest.NewRequest(http.MethodPost, "/fn/app.fn/hook", nil)
	reqCanonical.Header.Set(webhook.ValidatorSignatureHeader, sig)
	reqCanonical.Header.Set(webhook.ValidatorTimestampHeader, ts)
	if !verifyWebhook(whSecret, reqCanonical, body) {
		t.Fatal("verifyWebhook rejected valid canonical X-Logres-* headers")
	}

	// Legacy X-FlowCatalyst-* headers.
	reqLegacy := httptest.NewRequest(http.MethodPost, "/fn/app.fn/hook", nil)
	reqLegacy.Header.Set("X-FlowCatalyst-Signature", sig)
	reqLegacy.Header.Set("X-FlowCatalyst-Timestamp", ts)
	if !verifyWebhook(whSecret, reqLegacy, body) {
		t.Fatal("verifyWebhook rejected valid legacy X-FlowCatalyst-* headers")
	}

	// Tampered signature must fail.
	reqBad := httptest.NewRequest(http.MethodPost, "/fn/app.fn/hook", nil)
	reqBad.Header.Set(webhook.ValidatorSignatureHeader, "t=0,v1=deadbeef")
	reqBad.Header.Set(webhook.ValidatorTimestampHeader, ts)
	if verifyWebhook(whSecret, reqBad, body) {
		t.Fatal("verifyWebhook accepted tampered signature")
	}
}

func TestHTTPClientRefusesHTTPSDowngradeRedirect(t *testing.T) {
	httpTarget := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		w.WriteHeader(http.StatusOK)
	}))
	defer httpTarget.Close()

	httpsOrigin := httptest.NewTLSServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		http.Redirect(w, r, httpTarget.URL+"/cleartext", http.StatusFound)
	}))
	defer httpsOrigin.Close()

	originURL, _ := url.Parse(httpsOrigin.URL)
	targetURL, _ := url.Parse(httpTarget.URL)

	client := newHTTPClientWith(&netguard.Policy{AllowLoopback: true})
	tr := client.Transport.(*http.Transport).Clone()
	tr.TLSClientConfig = &tls.Config{InsecureSkipVerify: true} //nolint:gosec // httptest self-signed server
	client.Transport = tr

	ctx := context.WithValue(context.Background(), allowKey{}, []string{originURL.Host, targetURL.Host})
	req, err := http.NewRequestWithContext(ctx, http.MethodGet, httpsOrigin.URL+"/start", nil)
	if err != nil {
		t.Fatal(err)
	}
	resp, err := client.Do(req)
	if resp != nil && resp.Body != nil {
		_ = resp.Body.Close()
	}
	if err == nil || !errors.Is(err, netguard.ErrBlocked) {
		t.Fatalf("https->http redirect err = %v, want netguard.ErrBlocked", err)
	}
}
