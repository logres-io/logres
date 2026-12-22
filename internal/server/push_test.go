package server

import (
	"net/http"
	"net/http/httptest"
	"path/filepath"
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"seroni.logres.io/go/metrics"

	"github.com/logres-io/logres/internal/platform/pushgw"
)

func TestPushEnvironment(t *testing.T) {
	environ := []string{
		"FC_PUSH_ENABLED=true", "FC_PUSH_STREAM_SECRET=old", "FC_PUSH_DRIVER=redis", "FC_PUSH_STREAM_MAX_LIFETIME=30m",
		"LOGRES_PUSH_STREAM_SECRET=s3cret", "LOGRES_PUSH_RETENTION=1h", "LOGRES_PUSH_ENABLED=true",
		"LOGRES_PUSH_DB_POOL_MAX=3", "LOGRES_PUSH_DRIVER=", "FLOWCATALYST_PUSH_RECENT=5",
		"FC_ROUTER_ENABLED=true", "PUSH_DRIVER=ignored", "APP_ENV=local", "malformed",
	}
	for _, kv := range environ {
		if name, val, ok := strings.Cut(kv, "="); ok {
			t.Setenv(name, val)
		}
	}
	// LOGRES_ wins over FC_; an empty LOGRES_ value does not mask the FC_ one.
	assert.Equal(t, map[string]string{
		"APP_ENV": "production", "PUSH_STREAM_SECRET": "s3cret", "PUSH_DRIVER": "redis", "PUSH_STREAM_MAX_LIFETIME": "30m",
		"PUSH_RETENTION": "1h", "PUSH_RECENT": "5",
	}, PushEnvironment(environ))
}

func TestEnvDurationReadsTheLogresName(t *testing.T) {
	t.Setenv("FC_FIELD_ATTESTATION_STATUS_MAX_AGE", "48h")
	t.Setenv("LOGRES_FIELD_ATTESTATION_STATUS_MAX_AGE", "2h")
	assert.Equal(t, 2*time.Hour, envDuration("FC_FIELD_ATTESTATION_STATUS_MAX_AGE", time.Hour))
}

// The console reads the log the gateway writes, whichever prefix names the driver.
func TestPushConsoleLogFollowsTheLogresDriverName(t *testing.T) {
	t.Setenv("FC_PUSH_DRIVER", "")
	t.Setenv("LOGRES_PUSH_DRIVER", "redis")
	t.Setenv("LOGRES_REDIS_URL", "redis://127.0.0.1:1")
	_, postgres := pushConsole(nil, &repoSet{}).Log.(pushgw.PGLog)
	assert.False(t, postgres)
}

func TestPushEnabledFlag(t *testing.T) {
	t.Setenv("FC_PUSH_ENABLED", "")
	assert.False(t, LoadEnv().PushEnabled, "off by default in a deployed environment")
	t.Setenv("FC_PUSH_ENABLED", "true")
	assert.True(t, LoadEnv().PushEnabled)
}

func TestStandaloneGatewayNeedsThePlatformSigningKey(t *testing.T) {
	t.Setenv("FLOWCATALYST_JWT_PRIVATE_KEY", "")
	t.Setenv("FC_JWT_SIGNING_KEY_PEM", "")

	err := requireStandaloneSigningKey(EnvCfg{})
	require.Error(t, err, "no key: an ephemeral one would refuse every token")
	assert.Contains(t, err.Error(), "FLOWCATALYST_JWT_PRIVATE_KEY")
	assert.Contains(t, err.Error(), "ephemeral")

	assert.NoError(t, requireStandaloneSigningKey(EnvCfg{RouterDevMode: true}), "a development process may generate one")

	keyPath, kerr := EnsureSigningKeyFile(filepath.Join(t.TempDir(), "jwt.pem"))
	require.NoError(t, kerr)
	assert.NoError(t, requireStandaloneSigningKey(EnvCfg{JWTSigningKeyPath: keyPath}), "a key file")
	assert.Error(t, requireStandaloneSigningKey(EnvCfg{JWTSigningKeyPath: filepath.Join(t.TempDir(), "missing.pem")}), "an unreadable key file is no key")

	t.Setenv("FC_JWT_SIGNING_KEY_PEM", "-----BEGIN RSA PRIVATE KEY-----\nx\n-----END RSA PRIVATE KEY-----")
	assert.NoError(t, requireStandaloneSigningKey(EnvCfg{}), "an inline key")
}

func TestFrameworkMetricsAreExposedOnThePlatformListener(t *testing.T) {
	reg, err := metrics.NewRegistry()
	require.NoError(t, err)
	c, err := reg.Counter("fw_push_published_total", "Pushes the relay logged.")
	require.NoError(t, err)
	c.Inc()
	lc, err := reg.Counter("fc_push_ingest_items_total", "Pushes of ingest requests.", "application", "result")
	require.NoError(t, err)
	lc.With("shop", "accepted").Add(3)

	rec := httptest.NewRecorder()
	metricsRouter(EnvCfg{}, frameworkGatherer{reg: reg}).ServeHTTP(rec, httptest.NewRequest(http.MethodGet, "/metrics", nil))
	require.Equal(t, http.StatusOK, rec.Code)
	body := rec.Body.String()
	assert.Contains(t, body, "fw_push_published_total 1")
	assert.Contains(t, body, `fc_push_ingest_items_total{application="shop",result="accepted"} 3`)
	assert.Contains(t, body, "go_goroutines", "the platform's own series are still served")
}
