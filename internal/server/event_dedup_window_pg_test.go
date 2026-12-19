//go:build integration

package server

import (
	"errors"
	"path/filepath"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/testpg"
)

// The deployment's event deduplication window reaches the event repository at
// start, and one LoadEnv refused stops the server.
func TestBuildServices_EventDeduplicationWindow(t *testing.T) {
	pool := testpg.Pool(t)
	keyPath, err := EnsureSigningKeyFile(filepath.Join(t.TempDir(), "jwt.pem"))
	require.NoError(t, err)
	cfg := EnvCfg{
		JWTIssuer: "https://platform.example.com", JWTSigningKeyPath: keyPath,
		SessionTTLSecs: 3600, AccessTokenTTLSecs: 3600, RefreshTokenTTLSecs: 3600,
		FunctionsArtifactStore:   "file://" + t.TempDir(),
		EventDeduplicationWindow: 2 * time.Hour,
	}
	repos := buildRepos(pool)
	_, err = buildServices(cfg, pool, repos)
	require.NoError(t, err)
	assert.Equal(t, 2*time.Hour, repos.eventRepo.DeduplicationWindow())

	cfg.eventDedupWindowErr = errors.New("LOGRES_EVENT_DEDUPLICATION_WINDOW=\"10s\": out of bounds")
	_, err = buildServices(cfg, pool, buildRepos(pool))
	require.Error(t, err)
	assert.Contains(t, err.Error(), "event deduplication window")
}
