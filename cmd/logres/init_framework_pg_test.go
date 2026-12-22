//go:build integration

package main

import (
	"bytes"
	"context"
	"os"
	"os/exec"
	"path/filepath"
	"slices"
	"strconv"
	"strings"
	"testing"

	"github.com/jackc/pgx/v5"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/application"
	"github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	"github.com/logres-io/logres/internal/platform/shared/encryption"
	"github.com/logres-io/logres/internal/testpg"
)

// gitRepoForTest is an application root: a git repository whose .gitignore
// holds the given text.
func gitRepoForTest(t *testing.T, gitignore string) string {
	t.Helper()
	gitBin, err := exec.LookPath("git")
	if err != nil {
		t.Skip("git not on PATH")
	}
	dir := t.TempDir()
	c := exec.Command(gitBin, "-C", dir, "init", "-q")
	c.Env = append(gitEnv(), "GIT_CONFIG_GLOBAL=/dev/null", "GIT_CONFIG_SYSTEM=/dev/null")
	b, err := c.CombinedOutput()
	require.NoError(t, err, string(b))
	require.NoError(t, os.WriteFile(filepath.Join(dir, ".gitignore"), []byte(gitignore), 0o600))
	return dir
}

func runFrameworkInitForTest(t *testing.T, dbURL, root, code string, extra ...string) (string, error) {
	t.Helper()
	cmd := newInitCmd()
	var out bytes.Buffer
	cmd.SetOut(&out)
	cmd.SetErr(&out)
	cmd.SetArgs(append([]string{
		"--yes", "--database-url", dbURL, "--root", root,
		"--embedded-db-path", t.TempDir(),
		"--admin-email", "fw-init-admin@example.test", "--admin-password", "correct-horse-battery-staple-9",
		"--code", code, "--name", "Framework Init App",
		"--api-base-url", "http://localhost:1",
		"--framework", "--app-url", "http://localhost:8091",
	}, extra...))
	err := cmd.Execute()
	return out.String(), err
}

// `fcdev init --framework` end to end: the application, its service account,
// a PUBLIC login client for {app-url}/auth/callback, and a role and database
// of its own, all in .env.local under the framework's environment variables;
// no secret printed and no .env written. A second run is idempotent (same
// login client, the role's password kept); --regenerate-signing-secret
// replaces only the signing secret.
func TestInitFramework_EndToEnd(t *testing.T) {
	key, err := encryption.GenerateKey()
	require.NoError(t, err)
	t.Setenv("FLOWCATALYST_APP_KEY", key)
	ctx := context.Background()
	pool := testpg.Pool(t)
	dbURL := pool.Config().ConnString()
	root := gitRepoForTest(t, ".env.local\n")
	path := filepath.Join(root, envLocalRel)

	out, err := runFrameworkInitForTest(t, dbURL, root, "fw-init")
	require.NoError(t, err, out)
	assert.NoFileExists(t, filepath.Join(root, ".env"), "init writes the git-ignored .env.local, never the committed .env")
	assert.NoFileExists(t, filepath.Join(root, secretsLocalRel))
	assert.NotContains(t, out, "YAML configuration")
	got := envByLegacyPath(t, path)

	app, err := application.NewRepository(pool).FindByCode(ctx, "fw-init")
	require.NoError(t, err)
	require.NotNil(t, app)
	sa, err := serviceaccount.NewRepository(pool).FindByCode(ctx, "app:fw-init")
	require.NoError(t, err)
	require.NotNil(t, sa)
	require.NotNil(t, sa.WebhookCredentials.SigningSecret)
	require.NotNil(t, sa.WebhookCredentials.Token)

	assert.Equal(t, "http://localhost:1", got[fwKeyBaseURL])
	assert.Equal(t, "fw-init", got[fwKeyApplication])
	assert.Equal(t, *sa.WebhookCredentials.SigningSecret, got[fwKeySigningSecret], "the secret the platform signs with")
	assert.Equal(t, *sa.WebhookCredentials.Token, got[fwKeyBearerToken], "the token the platform sends")
	assert.NotEmpty(t, got[fwKeyClientSecret])
	saClient, err := auth.NewRepository(pool).OAuthClients.FindByClientID(ctx, got[fwKeyClientID])
	require.NoError(t, err)
	require.NotNil(t, saClient)
	assert.Contains(t, saClient.GrantTypes, "client_credentials")

	assert.Equal(t, "http://localhost:1", got[fwKeyAuthIssuer])
	assert.Equal(t, "http://localhost:8091", got[fwKeyAuthPublicURL])
	login, err := auth.NewRepository(pool).OAuthClients.FindByClientID(ctx, got[fwKeyAuthClientID])
	require.NoError(t, err)
	require.NotNil(t, login)
	assert.Equal(t, auth.OAuthClientPublic, login.ClientType)
	assert.Equal(t, []string{"http://localhost:8091/auth/callback"}, login.RedirectURIs)
	assert.Contains(t, login.ApplicationIDs, string(app.ID))
	assert.True(t, slices.Contains(login.GrantTypes, "authorization_code"))

	cc := pool.Config().ConnConfig
	assert.Equal(t, "jdbc:postgresql://"+cc.Host+":"+strconv.Itoa(int(cc.Port))+"/fw_init", got[fwKeyDBURL])
	assert.Equal(t, "fw_init", got[fwKeyDBUsername])
	assertLogsIn(t, cc, "fw_init", got[fwKeyDBPassword])
	var owner string
	require.NoError(t, pool.QueryRow(ctx, `SELECT pg_get_userbyid(datdba) FROM pg_database WHERE datname = 'fw_init'`).Scan(&owner))
	assert.Equal(t, "fw_init", owner)
	var super, createDB, createRole bool
	require.NoError(t, pool.QueryRow(ctx, `SELECT rolsuper, rolcreatedb, rolcreaterole FROM pg_roles WHERE rolname = 'fw_init'`).Scan(&super, &createDB, &createRole))
	assert.False(t, super || createDB || createRole, "the application's role has no server rights")

	for _, k := range []string{fwKeyClientSecret, fwKeySigningSecret, fwKeyBearerToken, fwKeyDBPassword} {
		assert.NotContains(t, out, got[k], "%s printed", k)
	}
	assert.Contains(t, out, "DATABASE_INSTANCES_MAIN_PASSWORD (secret, not shown)")

	// Again: not refused; the same login client, the password kept, the
	// secrets left as they are.
	out, err = runFrameworkInitForTest(t, dbURL, root, "fw-init")
	require.NoError(t, err, out)
	again := envByLegacyPath(t, path)
	assert.Equal(t, got, again, out)
	assert.Contains(t, out, "reused")
	assert.Contains(t, out, "the file's password logs in")
	assert.NotContains(t, readFileForTest(t, path), envReplacedPrefix)

	// A password that no longer logs in is set anew (its old value kept in
	// the comment, as for every replaced secret).
	_, err = pool.Exec(ctx, `ALTER ROLE fw_init PASSWORD 'changed-elsewhere'`)
	require.NoError(t, err)
	out, err = runFrameworkInitForTest(t, dbURL, root, "fw-init")
	require.NoError(t, err, out)
	assert.Contains(t, out, "its password was set anew")
	newPW := readEnvFileValue(path, fwEnvName(fwKeyDBPassword))
	assert.NotEqual(t, got[fwKeyDBPassword], newPW)
	assertLogsIn(t, cc, "fw_init", newPW)

	// --regenerate-signing-secret: only the signing secret changes.
	out, err = runFrameworkInitForTest(t, dbURL, root, "fw-init", "--regenerate-signing-secret")
	require.NoError(t, err, out)
	after := envByLegacyPath(t, path)
	sa, err = serviceaccount.NewRepository(pool).FindByCode(ctx, "app:fw-init")
	require.NoError(t, err)
	assert.NotEqual(t, got[fwKeySigningSecret], after[fwKeySigningSecret])
	assert.Equal(t, *sa.WebhookCredentials.SigningSecret, after[fwKeySigningSecret])
	assert.Equal(t, got[fwKeyClientSecret], after[fwKeyClientSecret])
	assert.Equal(t, got[fwKeyBearerToken], after[fwKeyBearerToken])
	assert.NotContains(t, out, after[fwKeySigningSecret])
}

// An existing application whose file has none of the service account's
// secrets: init still provisions the rest and names what is missing.
func TestInitFramework_ExistingApplicationNamesMissingSecrets(t *testing.T) {
	key, err := encryption.GenerateKey()
	require.NoError(t, err)
	t.Setenv("FLOWCATALYST_APP_KEY", key)
	pool := testpg.Pool(t)
	dbURL := pool.Config().ConnString()

	// Made the old way (.env), then moved to the framework.
	out, err := runFrameworkInitForTest(t, dbURL, t.TempDir(), "fw-moved", "--framework=false", "--app-url", "")
	require.NoError(t, err, out)

	root := gitRepoForTest(t, "/.env.local\n")
	out, err = runFrameworkInitForTest(t, dbURL, root, "fw-moved", "--no-app-db")
	require.NoError(t, err, out)
	got := envByLegacyPath(t, filepath.Join(root, envLocalRel))
	assert.Equal(t, "fw-moved", got[fwKeyApplication])
	assert.NotEmpty(t, got[fwKeyClientID], "the client id is not secret and is found again")
	assert.NotEmpty(t, got[fwKeyAuthClientID])
	for _, k := range []string{fwKeyClientSecret, fwKeySigningSecret, fwKeyBearerToken, fwKeyDBURL, fwKeyDBPassword} {
		assert.NotContains(t, got, k)
	}
	assert.Contains(t, out, "Still missing: LOGRES_CLIENT_SECRET, LOGRES_RECEIVERS_SIGNING_SECRET, LOGRES_RECEIVERS_BEARER_TOKEN")
	assert.Contains(t, out, "set LOGRES_CLIENT_SECRET")
	var exists bool
	require.NoError(t, pool.QueryRow(context.Background(), `SELECT EXISTS(SELECT 1 FROM pg_database WHERE datname = 'fw_moved')`).Scan(&exists))
	assert.False(t, exists, "--no-app-db creates no database")
}

// A file git does not ignore: refused before anything is created.
func TestInitFramework_RefusesAnUnignoredFile(t *testing.T) {
	pool := testpg.Pool(t)
	root := gitRepoForTest(t, "bin/\n")

	out, err := runFrameworkInitForTest(t, pool.Config().ConnString(), root, "fw-refused")
	require.Error(t, err, out)
	assert.Contains(t, err.Error(), "not git-ignored")
	app, err := application.NewRepository(pool).FindByCode(context.Background(), "fw-refused")
	require.NoError(t, err)
	assert.Nil(t, app, "nothing created")
	assert.NoFileExists(t, filepath.Join(root, envLocalRel))
}

// The ignore line of the YAML layout does not make .env.local safe: refused.
func TestInitFramework_RefusesAnUnignoredEnvLocal(t *testing.T) {
	pool := testpg.Pool(t)
	root := gitRepoForTest(t, "config/secrets.local.yaml\n")

	out, err := runFrameworkInitForTest(t, pool.Config().ConnString(), root, "fw-refused-env")
	require.Error(t, err, out)
	assert.Contains(t, err.Error(), ".env.local is not git-ignored")
	app, err := application.NewRepository(pool).FindByCode(context.Background(), "fw-refused-env")
	require.NoError(t, err)
	assert.Nil(t, app, "nothing created")
}

// An application with config/application.yaml is on the YAML-configured
// framework: init writes config/secrets.local.yaml as before, no .env.local,
// and says that it should be run again after the move to .env files.
func TestInitFramework_YAMLLayout(t *testing.T) {
	key, err := encryption.GenerateKey()
	require.NoError(t, err)
	t.Setenv("FLOWCATALYST_APP_KEY", key)
	pool := testpg.Pool(t)
	root := gitRepoForTest(t, "config/secrets.local.yaml\n")
	require.NoError(t, os.MkdirAll(filepath.Join(root, "config"), 0o755))
	require.NoError(t, os.WriteFile(filepath.Join(root, applicationYAMLRel), []byte("app:\n  name: orders\n"), 0o600))

	out, err := runFrameworkInitForTest(t, pool.Config().ConnString(), root, "fw-yaml", "--no-app-db")
	require.NoError(t, err, out)
	assert.Equal(t, 1, strings.Count(out, "still uses YAML configuration"), out)
	assert.Contains(t, out, "seroni config from-yaml")
	assert.NoFileExists(t, filepath.Join(root, envLocalRel))
	got := flatYAML(t, filepath.Join(root, secretsLocalRel))
	assert.Equal(t, "fw-yaml", got[fwKeyApplication])
	assert.NotEmpty(t, got[fwKeySigningSecret])
	assert.NotContains(t, got, fwKeyDBURL)
	assert.Equal(t, "app:\n  name: orders\n", readFileForTest(t, filepath.Join(root, applicationYAMLRel)), "the application's file is untouched")
}

// envByLegacyPath reads an .env.local into a map under the dotted keys init
// gathers them by (flowcatalyst.client-id, ...), as the YAML tests do.
func envByLegacyPath(t *testing.T, path string) map[string]string {
	t.Helper()
	all := strictEnvForTest(t, readFileForTest(t, path))
	got := map[string]string{}
	for _, k := range testFrameworkKeys {
		if v, ok := all[k.envName()]; ok {
			got[k.Path] = v
		}
	}
	return got
}

func assertLogsIn(t *testing.T, server *pgx.ConnConfig, role, password string) {
	t.Helper()
	cfg := server.Copy()
	cfg.User, cfg.Password, cfg.Database = role, password, role
	conn, err := pgx.ConnectConfig(context.Background(), cfg)
	require.NoError(t, err, "role %s logs in to its database", role)
	var tableCreated bool
	_, err = conn.Exec(context.Background(), `CREATE TABLE IF NOT EXISTS fwinit_probe (id int)`)
	tableCreated = err == nil
	assert.True(t, tableCreated, "the role may create tables in its database: %v", err)
	_ = conn.Close(context.Background())
}
