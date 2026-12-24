package processmanager

import (
	"context"
	"crypto/hmac"
	"crypto/sha256"
	"encoding/hex"
	"io"
	"net/http"
	"net/http/httptest"
	"testing"

	"github.com/stretchr/testify/require"
)

type fixedTarget struct{ url, secret string }

func (f fixedTarget) ResolveTarget(context.Context, Manager, Version) (string, string, error) {
	return f.url, f.secret, nil
}

// Every SDK's verifier takes the timestamp and the body with nothing between
// them, whichever pair of headers it reads.
func TestADecisionRequestIsSignedLikeADelivery(t *testing.T) {
	var got http.Header
	var body []byte
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		got = r.Header.Clone()
		body, _ = io.ReadAll(r.Body)
		_, _ = io.WriteString(w, `{"outcome":"NO_OP"}`)
	}))
	defer srv.Close()

	e := &HTTPDecisionExecutor{Client: srv.Client(), Resolver: fixedTarget{srv.URL, "whsec"}}
	resp, err := e.Execute(context.Background(), Manager{Code: "orders:sales:delivery"}, Version{}, DecisionRequest{ProtocolVersion: 1})
	require.NoError(t, err)
	require.Equal(t, OutcomeNoOp, resp.Outcome)
	require.NotEmpty(t, body)
	for _, brand := range []string{"X-Logres-", "X-FlowCatalyst-"} {
		ts := got.Get(brand + "Timestamp")
		require.NotEmpty(t, ts)
		mac := hmac.New(sha256.New, []byte("whsec"))
		mac.Write([]byte(ts))
		mac.Write(body)
		require.Equal(t, hex.EncodeToString(mac.Sum(nil)), got.Get(brand+"Signature"))
	}
}
