package main

import (
	"bytes"
	"os"
	"os/exec"
	"path/filepath"
	"strconv"
	"strings"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"
	"go.yaml.in/yaml/v3"
)

func writeSecretsForTest(t *testing.T, path string, keys []frameworkKey) string {
	t.Helper()
	var out bytes.Buffer
	require.NoError(t, writeFrameworkSecrets(&out, path, keys))
	return out.String()
}

// flatYAML reads a file the way the framework does: every leaf under its
// dotted path, nested or written dotted.
func flatYAML(t *testing.T, path string) map[string]string {
	t.Helper()
	b, err := os.ReadFile(path)
	require.NoError(t, err)
	var doc yaml.Node
	require.NoError(t, yaml.Unmarshal(b, &doc))
	got := map[string]string{}
	var walk func(prefix string, n *yaml.Node)
	walk = func(prefix string, n *yaml.Node) {
		for i := 0; i+1 < len(n.Content); i += 2 {
			k, v := n.Content[i].Value, n.Content[i+1]
			if prefix != "" {
				k = prefix + "." + k
			}
			if v.Kind == yaml.MappingNode {
				walk(k, v)
				continue
			}
			_, dup := got[k]
			require.False(t, dup, "key %s written twice", k)
			got[k] = v.Value
		}
	}
	walk("", doc.Content[0])
	return got
}

var testFrameworkKeys = []frameworkKey{
	{Path: fwKeyBaseURL, Value: "http://localhost:8080"},
	{Path: fwKeyApplication, Value: "orders"},
	{Path: fwKeyClientID, Value: "oac_testclient"},
	{Path: fwKeyClientSecret, Value: "test-client-value", Secret: true},
	{Path: fwKeySigningSecret, Value: "test-signing-value", Secret: true},
	{Path: fwKeyBearerToken, Value: "test-bearer-value", Secret: true},
	{Path: fwKeyAuthIssuer, Value: "http://localhost:8080"},
	{Path: fwKeyAuthClientID, Value: "oac_testlogin"},
	{Path: fwKeyAuthPublicURL, Value: "http://localhost:8091"},
	{Path: fwKeyDBURL, Value: "jdbc:postgresql://localhost:15432/orders"},
	{Path: fwKeyDBUsername, Value: "orders"},
	{Path: fwKeyDBPassword, Value: "test-db-value", Secret: true},
}

// A new file holds the framework's keys nested, under a header that says
// what it is, mode 0600; the output names the keys and shows no secret.
func TestWriteFrameworkSecrets_NewFile(t *testing.T) {
	t.Parallel()
	path := filepath.Join(t.TempDir(), "config", "secrets.local.yaml")

	out := writeSecretsForTest(t, path, testFrameworkKeys)

	content := readFileForTest(t, path)
	assert.True(t, strings.HasPrefix(content, "# Local secrets of this application"), content)
	assert.Contains(t, content, "flowcatalyst:\n  base-url: http://localhost:8080\n  application: orders\n")
	assert.Contains(t, content, "  receivers:\n    signing-secret: test-signing-value\n    bearer-token: test-bearer-value\n")
	assert.Contains(t, content, "database:\n  instances:\n    main:\n      url: jdbc:postgresql://localhost:15432/orders\n")
	want := map[string]string{}
	for _, k := range testFrameworkKeys {
		want[k.Path] = k.Value
	}
	assert.Equal(t, want, flatYAML(t, path))

	info, err := os.Stat(path)
	require.NoError(t, err)
	assert.Equal(t, os.FileMode(0o600), info.Mode().Perm())

	assert.Contains(t, out, "created")
	assert.Contains(t, out, fwKeyClientSecret+" (secret, not shown)")
	assert.Contains(t, out, fwKeyDBURL+": jdbc:postgresql://localhost:15432/orders")
	for _, k := range testFrameworkKeys {
		if k.Secret {
			assert.NotContains(t, out, k.Value, "a secret was printed")
		}
	}

	// The same keys again change nothing.
	assert.Contains(t, writeSecretsForTest(t, path, testFrameworkKeys), "already current")
}

// The developer's keys, comments and order stay; a key written dotted is
// rewritten where it is, never added a second time; a replaced secret keeps
// its old value in a comment above it; the mode becomes 0600.
func TestWriteFrameworkSecrets_MergesIntoExistingFile(t *testing.T) {
	t.Parallel()
	path := filepath.Join(t.TempDir(), "secrets.local.yaml")
	existing := "# my notes\n" +
		"http-clients:\n  instances:\n    notifier:\n      key: mine # the notifier's\n" +
		"flowcatalyst.receivers.signing-secret: set-by-hand\n" +
		"flowcatalyst:\n  client-secret: \"\"\n" +
		"database:\n  instances:\n    main:\n      pool: { max: 3 }\n"
	require.NoError(t, os.WriteFile(path, []byte(existing), 0o644))

	out := writeSecretsForTest(t, path, testFrameworkKeys)

	content := readFileForTest(t, path)
	assert.True(t, strings.HasPrefix(content, "# my notes\n"), content)
	assert.Contains(t, content, "key: mine # the notifier's")
	assert.Contains(t, content, yamlReplacedPrefix+"set-by-hand\nflowcatalyst.receivers.signing-secret: test-signing-value\n")
	got := flatYAML(t, path)
	assert.Equal(t, "mine", got["http-clients.instances.notifier.key"])
	assert.Equal(t, "3", got["database.instances.main.pool.max"])
	assert.Equal(t, "test-signing-value", got[fwKeySigningSecret])
	assert.Equal(t, "test-client-value", got[fwKeyClientSecret], "an empty value is replaced without a comment")
	assert.NotContains(t, content, yamlReplacedPrefix+"\n")
	assert.Equal(t, "test-db-value", readFrameworkSecret(path, fwKeyDBPassword))
	assert.Equal(t, "test-signing-value", readFrameworkSecret(path, fwKeySigningSecret))
	assert.Contains(t, out, fwKeySigningSecret+" replaced")
	assert.NotContains(t, out, "set-by-hand")

	info, err := os.Stat(path)
	require.NoError(t, err)
	assert.Equal(t, os.FileMode(0o600), info.Mode().Perm())

	// A second replacement keeps only the latest old value.
	keys := append([]frameworkKey(nil), testFrameworkKeys...)
	keys[4].Value = "test-signing-value-2"
	writeSecretsForTest(t, path, keys)
	content = readFileForTest(t, path)
	assert.Equal(t, 1, strings.Count(content, yamlReplacedPrefix))
	assert.Contains(t, content, yamlReplacedPrefix+"test-signing-value\n")
}

func TestWriteFrameworkSecrets_RefusesWhatItCannotMerge(t *testing.T) {
	t.Parallel()
	for name, content := range map[string]string{
		"not YAML":           "flowcatalyst: [\n",
		"not a mapping":      "- a\n- b\n",
		"a value in the way": "flowcatalyst: on\n",
		"a mapping as leaf":  "auth:\n  issuer:\n    x: y\n",
	} {
		t.Run(name, func(t *testing.T) {
			t.Parallel()
			path := filepath.Join(t.TempDir(), "secrets.local.yaml")
			require.NoError(t, os.WriteFile(path, []byte(content), 0o600))
			var out bytes.Buffer
			err := writeFrameworkSecrets(&out, path, testFrameworkKeys)
			require.Error(t, err)
			assert.Contains(t, err.Error(), "nothing was written")
			assert.Equal(t, content, readFileForTest(t, path))
		})
	}
}

func TestReadFrameworkSecret_MissingIsEmpty(t *testing.T) {
	t.Parallel()
	dir := t.TempDir()
	assert.Empty(t, readFrameworkSecret(filepath.Join(dir, "none.yaml"), fwKeyDBPassword))
	path := filepath.Join(dir, "s.yaml")
	require.NoError(t, os.WriteFile(path, []byte("database:\n  instances:\n    main:\n      password:\n"), 0o600))
	assert.Empty(t, readFrameworkSecret(path, fwKeyDBPassword))
}

func TestAppDatabaseName(t *testing.T) {
	t.Parallel()
	for code, want := range map[string]string{"orders": "orders", "order-intake": "order_intake", "a1-b2": "a1_b2"} {
		got, err := appDatabaseName(code)
		require.NoError(t, err, code)
		assert.Equal(t, want, got)
	}
	for _, code := range []string{"flowcatalyst", "postgres", "template0", "template1", "pg-stat", "1abc", "", strings.Repeat("a", 64)} {
		_, err := appDatabaseName(code)
		assert.Error(t, err, code)
	}
}

func TestCheckFrameworkCode(t *testing.T) {
	t.Parallel()
	require.NoError(t, checkFrameworkCode("order-intake"))
	for _, code := range []string{"order_intake", "Orders", "1orders", ""} {
		assert.Error(t, checkFrameworkCode(code), code)
	}
}

func TestCheckAppOrigin(t *testing.T) {
	t.Parallel()
	for raw, want := range map[string]string{
		"http://localhost:8091":    "http://localhost:8091",
		"http://localhost:8091/":   "http://localhost:8091",
		"https://app.example.test": "https://app.example.test",
	} {
		got, err := checkAppOrigin(raw)
		require.NoError(t, err, raw)
		assert.Equal(t, want, got)
	}
	for _, raw := range []string{"localhost:8091", "ftp://localhost", "http://localhost:8091/app", "http://localhost?x=1", "http://localhost#f", "http://u:p@localhost", ""} {
		_, err := checkAppOrigin(raw)
		assert.Error(t, err, raw)
	}
}

// The ignore check against real repositories: ignored passes, not ignored
// and tracked are refused (naming the fix), no repository is a warning.
func TestCheckSecretsIgnored(t *testing.T) {
	gitBin, err := exec.LookPath("git")
	if err != nil {
		t.Skip("git not on PATH")
	}
	for _, k := range []string{"GIT_DIR", "GIT_WORK_TREE", "GIT_INDEX_FILE"} {
		t.Setenv(k, "") // gitEnv drops them; make sure a hook's value cannot leak in
	}
	git := func(dir string, args ...string) {
		t.Helper()
		c := exec.Command(gitBin, append([]string{"-C", dir}, args...)...)
		c.Env = append(gitEnv(), "GIT_CONFIG_GLOBAL=/dev/null", "GIT_CONFIG_SYSTEM=/dev/null")
		b, err := c.CombinedOutput()
		require.NoError(t, err, string(b))
	}
	repo := func(t *testing.T, gitignore string) string {
		dir := t.TempDir()
		git(dir, "init", "-q")
		if gitignore != "" {
			require.NoError(t, os.WriteFile(filepath.Join(dir, ".gitignore"), []byte(gitignore), 0o600))
		}
		return dir
	}

	t.Run("ignored", func(t *testing.T) {
		warning, err := checkSecretsIgnored(repo(t, "config/secrets.local.yaml\n"), secretsLocalRel)
		require.NoError(t, err)
		assert.Empty(t, warning)
	})
	t.Run("not ignored", func(t *testing.T) {
		_, err := checkSecretsIgnored(repo(t, "bin/\n"), secretsLocalRel)
		require.Error(t, err)
		assert.Contains(t, err.Error(), "not git-ignored")
		assert.Contains(t, err.Error(), "nothing was created")
	})
	t.Run("tracked", func(t *testing.T) {
		dir := repo(t, "")
		require.NoError(t, os.MkdirAll(filepath.Join(dir, "config"), 0o755))
		require.NoError(t, os.WriteFile(filepath.Join(dir, "config", "secrets.local.yaml"), []byte("a: b\n"), 0o600))
		git(dir, "add", "config/secrets.local.yaml")
		require.NoError(t, os.WriteFile(filepath.Join(dir, ".gitignore"), []byte("config/secrets.local.yaml\n"), 0o600))
		_, err := checkSecretsIgnored(dir, secretsLocalRel)
		require.Error(t, err)
		assert.Contains(t, err.Error(), "is tracked by git")
	})
	t.Run("no repository", func(t *testing.T) {
		dir := t.TempDir()
		t.Setenv("GIT_CEILING_DIRECTORIES", filepath.Dir(dir))
		warning, err := checkSecretsIgnored(dir, secretsLocalRel)
		require.NoError(t, err)
		assert.Contains(t, warning, "not in a git repository")
	})
	t.Run("env.local ignored", func(t *testing.T) {
		warning, err := checkSecretsIgnored(repo(t, ".env.local\n"), envLocalRel)
		require.NoError(t, err)
		assert.Empty(t, warning)
	})
	t.Run("env.local not ignored", func(t *testing.T) {
		// The YAML file's line does not cover .env.local.
		_, err := checkSecretsIgnored(repo(t, "config/secrets.local.yaml\n.env\n"), envLocalRel)
		require.Error(t, err)
		assert.Contains(t, err.Error(), ".env.local is not git-ignored")
		assert.Contains(t, err.Error(), `Add the line ".env.local"`)
		assert.Contains(t, err.Error(), "nothing was created")
	})
	t.Run("env.local tracked", func(t *testing.T) {
		dir := repo(t, "")
		require.NoError(t, os.WriteFile(filepath.Join(dir, ".env.local"), []byte("A=b\n"), 0o600))
		git(dir, "add", ".env.local")
		require.NoError(t, os.WriteFile(filepath.Join(dir, ".gitignore"), []byte(".env.local\n"), 0o600))
		_, err := checkSecretsIgnored(dir, envLocalRel)
		require.Error(t, err)
		assert.Contains(t, err.Error(), ".env.local is tracked by git")
		assert.Contains(t, err.Error(), "git rm --cached .env.local")
	})
	t.Run("no directory", func(t *testing.T) {
		_, err := checkSecretsIgnored(filepath.Join(t.TempDir(), "missing"), secretsLocalRel)
		require.Error(t, err)
	})
}

// ─── .env.local ────────────────────────────────────────────────────────

// strictEnvForTest parses a file by section 4 of the framework's .env
// contract (an independent, deliberately plain reading of the rules) and
// fails the test on any line the framework would refuse. It returns the
// values by name.
func strictEnvForTest(t *testing.T, content string) map[string]string {
	t.Helper()
	got := map[string]string{}
	content = strings.TrimPrefix(content, "\ufeff")
	content = strings.TrimSuffix(content, "\n")
	for i, line := range strings.Split(content, "\n") {
		line = strings.TrimSuffix(line, "\r")
		where := "line " + strconv.Itoa(i+1) + " " + line
		trimmed := strings.Trim(line, " \t")
		if trimmed == "" || strings.HasPrefix(trimmed, "#") {
			continue
		}
		trimmed = strings.TrimPrefix(trimmed, "export ")
		name, rest, ok := strings.Cut(trimmed, "=")
		require.True(t, ok, "no-equals: %s", where)
		name = strings.Trim(name, " \t")
		require.Regexp(t, `^[A-Z_][A-Z0-9_]*$`, name, "bad-name: %s", where)
		_, dup := got[name]
		require.False(t, dup, "duplicate: %s", where)
		rest = strings.TrimLeft(rest, " \t")
		var value string
		switch {
		case strings.HasPrefix(rest, `"`):
			var b strings.Builder
			i := 1
			closed := false
			for ; i < len(rest); i++ {
				c := rest[i]
				if c == '"' {
					closed = true
					i++
					break
				}
				if c == '\\' {
					require.Less(t, i+1, len(rest), "bad-escape: %s", where)
					i++
					switch rest[i] {
					case '\\', '"':
						b.WriteByte(rest[i])
					case 'n':
						b.WriteByte('\n')
					default:
						require.Fail(t, "bad-escape: "+where)
					}
					continue
				}
				b.WriteByte(c)
			}
			require.True(t, closed, "unclosed-quote: %s", where)
			after := strings.Trim(rest[i:], " \t")
			require.True(t, after == "" || strings.HasPrefix(after, "#"), "after-quote: %s", where)
			value = b.String()
		case strings.HasPrefix(rest, "'"):
			end := strings.IndexByte(rest[1:], '\'')
			require.GreaterOrEqual(t, end, 0, "unclosed-quote: %s", where)
			after := strings.Trim(rest[end+2:], " \t")
			require.True(t, after == "" || strings.HasPrefix(after, "#"), "after-quote: %s", where)
			value = rest[1 : 1+end]
		default:
			value = strings.TrimRight(rest, " \t")
			require.False(t, strings.HasPrefix(value, "#") || strings.Contains(value, " #") || strings.Contains(value, "\t#"),
				"unquoted-comment: %s", where)
		}
		got[name] = value
	}
	return got
}

func testEnvKeysByName() map[string]string {
	want := map[string]string{}
	for _, k := range testFrameworkKeys {
		want[k.envName()] = k.Value
	}
	return want
}

func TestFrameworkKeyEnvNames(t *testing.T) {
	t.Parallel()
	var got []string
	for _, k := range testFrameworkKeys {
		got = append(got, k.envName())
	}
	assert.Equal(t, []string{
		"LOGRES_BASE_URL", "LOGRES_APPLICATION", "LOGRES_CLIENT_ID", "LOGRES_CLIENT_SECRET",
		"LOGRES_RECEIVERS_SIGNING_SECRET", "LOGRES_RECEIVERS_BEARER_TOKEN",
		"AUTH_ISSUER", "AUTH_CLIENT_ID", "AUTH_PUBLIC_BASE_URL",
		"DATABASE_INSTANCES_MAIN_URL", "DATABASE_INSTANCES_MAIN_USERNAME", "DATABASE_INSTANCES_MAIN_PASSWORD",
	}, got)
}

// A new .env.local: the header, then every key under its environment
// variable in the order init gathers them, mode 0600; the output names the
// variables and shows no secret.
func TestWriteFrameworkEnv_NewFile(t *testing.T) {
	t.Parallel()
	path := filepath.Join(t.TempDir(), ".env.local")
	var buf bytes.Buffer
	require.NoError(t, writeFrameworkEnv(&buf, path, testFrameworkKeys))
	out := buf.String()

	assert.Equal(t, "# Local secrets and overrides of this application, read by the Seroni framework only when\n"+
		"# APP_ENV is local or test. Written by `fcdev init --framework`. Never commit this file.\n"+
		"LOGRES_BASE_URL=http://localhost:8080\n"+
		"LOGRES_APPLICATION=orders\n"+
		"LOGRES_CLIENT_ID=oac_testclient\n"+
		"LOGRES_CLIENT_SECRET=test-client-value\n"+
		"LOGRES_RECEIVERS_SIGNING_SECRET=test-signing-value\n"+
		"LOGRES_RECEIVERS_BEARER_TOKEN=test-bearer-value\n"+
		"AUTH_ISSUER=http://localhost:8080\n"+
		"AUTH_CLIENT_ID=oac_testlogin\n"+
		"AUTH_PUBLIC_BASE_URL=http://localhost:8091\n"+
		"DATABASE_INSTANCES_MAIN_URL=jdbc:postgresql://localhost:15432/orders\n"+
		"DATABASE_INSTANCES_MAIN_USERNAME=orders\n"+
		"DATABASE_INSTANCES_MAIN_PASSWORD=test-db-value\n", readFileForTest(t, path))
	assert.Equal(t, testEnvKeysByName(), strictEnvForTest(t, readFileForTest(t, path)))

	info, err := os.Stat(path)
	require.NoError(t, err)
	assert.Equal(t, os.FileMode(0o600), info.Mode().Perm())

	assert.Contains(t, out, "created")
	assert.Contains(t, out, "LOGRES_CLIENT_SECRET (secret, not shown)")
	assert.Contains(t, out, "DATABASE_INSTANCES_MAIN_URL: jdbc:postgresql://localhost:15432/orders")
	for _, k := range testFrameworkKeys {
		if k.Secret {
			assert.NotContains(t, out, k.Value, "a secret was printed")
		}
	}
	buf.Reset()
	require.NoError(t, writeFrameworkEnv(&buf, path, testFrameworkKeys))
	assert.Contains(t, buf.String(), "already current")
}

// Other lines, comments and order stay; a key present is rewritten where it
// is, never added twice; a replaced secret keeps its old value in a comment;
// the mode becomes 0600.
func TestWriteFrameworkEnv_MergesIntoExistingFile(t *testing.T) {
	t.Parallel()
	path := filepath.Join(t.TempDir(), ".env.local")
	existing := "# my notes\n" +
		"HTTP_CLIENTS_NOTIFIER_KEY=mine\n" +
		"export LOGRES_RECEIVERS_SIGNING_SECRET=set-by-hand\n" +
		"LOGRES_CLIENT_SECRET=\n" +
		"AUTH_ISSUER=http://old.example.test\n" +
		"\n" +
		"APP_NAME=\"my shop\"\n"
	require.NoError(t, os.WriteFile(path, []byte(existing), 0o644)) //nolint:gosec // G306: a wider mode on purpose, to see it narrowed

	var buf bytes.Buffer
	require.NoError(t, writeFrameworkEnv(&buf, path, testFrameworkKeys))
	out := buf.String()
	content := readFileForTest(t, path)

	assert.True(t, strings.HasPrefix(content, "# my notes\nHTTP_CLIENTS_NOTIFIER_KEY=mine\n"+
		envReplacedPrefix+"export LOGRES_RECEIVERS_SIGNING_SECRET=set-by-hand\n"+
		"LOGRES_RECEIVERS_SIGNING_SECRET=test-signing-value\n"+
		"LOGRES_CLIENT_SECRET=test-client-value\n"+
		"AUTH_ISSUER=http://localhost:8080\n"+
		"\n"+
		"APP_NAME=\"my shop\"\n"), content, "kept lines and order; keys replaced where they were")
	assert.Contains(t, content, "\n\n# Added by `fcdev init --framework`\nLOGRES_BASE_URL=http://localhost:8080\nLOGRES_APPLICATION=orders\n")
	assert.Equal(t, 1, strings.Count(content, "\nLOGRES_RECEIVERS_SIGNING_SECRET="), "the comment is not a second assignment")
	assert.NotContains(t, content, envReplacedPrefix+"LOGRES_CLIENT_SECRET", "an empty value is replaced without a comment")

	got := strictEnvForTest(t, content)
	assert.Equal(t, "my shop", got["APP_NAME"])
	assert.Equal(t, "mine", got["HTTP_CLIENTS_NOTIFIER_KEY"])
	assert.Equal(t, "test-signing-value", got["LOGRES_RECEIVERS_SIGNING_SECRET"])
	for name, v := range testEnvKeysByName() {
		assert.Equal(t, v, got[name], name)
	}
	assert.Equal(t, "test-signing-value", readEnvFileValue(path, "LOGRES_RECEIVERS_SIGNING_SECRET"))
	assert.Contains(t, out, "LOGRES_RECEIVERS_SIGNING_SECRET replaced")
	assert.NotContains(t, out, "set-by-hand")

	info, err := os.Stat(path)
	require.NoError(t, err)
	assert.Equal(t, os.FileMode(0o600), info.Mode().Perm())

	// A second replacement keeps only the latest old value.
	keys := append([]frameworkKey(nil), testFrameworkKeys...)
	keys[4].Value = "test-signing-value-2"
	require.NoError(t, writeFrameworkEnv(&bytes.Buffer{}, path, keys))
	content = readFileForTest(t, path)
	assert.Equal(t, 1, strings.Count(content, envReplacedPrefix))
	assert.Contains(t, content, envReplacedPrefix+"LOGRES_RECEIVERS_SIGNING_SECRET=test-signing-value\nLOGRES_RECEIVERS_SIGNING_SECRET=test-signing-value-2\n")
	strictEnvForTest(t, content)
}

// A name given twice in a file is kept once (the framework fails on two).
func TestWriteFrameworkEnv_KeepsANameOnce(t *testing.T) {
	t.Parallel()
	path := filepath.Join(t.TempDir(), ".env.local")
	require.NoError(t, os.WriteFile(path, []byte("AUTH_ISSUER=a\nAUTH_ISSUER=b\n"), 0o600))
	require.NoError(t, writeFrameworkEnv(&bytes.Buffer{}, path, testFrameworkKeys))
	assert.Equal(t, 1, strings.Count(readFileForTest(t, path), "AUTH_ISSUER="))
	strictEnvForTest(t, readFileForTest(t, path))
}

// A value that is empty or made of safe characters is bare; any other is
// double-quoted with only \\ and \" escaped; each reads back as written.
func TestWriteFrameworkEnv_Quoting(t *testing.T) {
	t.Parallel()
	for value, line := range map[string]string{
		"":                          "AUTH_ISSUER=",
		"plain-value_1.2/x:y@z%+=,": "AUTH_ISSUER=plain-value_1.2/x:y@z%+=,",
		"has blank":                 `AUTH_ISSUER="has blank"`,
		"#fff":                      `AUTH_ISSUER="#fff"`,
		"a#b":                       `AUTH_ISSUER="a#b"`,
		`say "hi"`:                  `AUTH_ISSUER="say \"hi\""`,
		`back\slash`:                `AUTH_ISSUER="back\\slash"`,
		`'single'`:                  `AUTH_ISSUER="'single'"`,
		"pa$$word":                  `AUTH_ISSUER="pa$$word"`,
		"tab\there":                 "AUTH_ISSUER=\"tab\there\"",
		"trailing ":                 `AUTH_ISSUER="trailing "`,
		"ünï":                       `AUTH_ISSUER="ünï"`,
		`x\"y#z '"'`:                `AUTH_ISSUER="x\\\"y#z '\"'"`,
	} {
		path := filepath.Join(t.TempDir(), ".env.local")
		require.NoError(t, writeFrameworkEnv(&bytes.Buffer{}, path, []frameworkKey{{Path: fwKeyAuthIssuer, Value: value}}))
		content := readFileForTest(t, path)
		assert.Contains(t, content, "\n"+line+"\n", "value %q", value)
		assert.Equal(t, value, strictEnvForTest(t, content)["AUTH_ISSUER"], "value %q", value)
		assert.Equal(t, value, readEnvFileValue(path, "AUTH_ISSUER"), "value %q", value)
	}
}

// A value with a line break is refused, naming the variable and not the
// value; neither a new nor an existing file is written.
func TestWriteFrameworkEnv_RefusesALineBreak(t *testing.T) {
	t.Parallel()
	for _, value := range []string{"zq\nzq", "zq\rzq", "zq\r\nzq"} {
		dir := t.TempDir()
		fresh := filepath.Join(dir, "fresh.env")
		keys := []frameworkKey{{Path: fwKeyApplication, Value: "orders"}, {Path: fwKeyClientSecret, Value: value, Secret: true}}
		err := writeFrameworkEnv(&bytes.Buffer{}, fresh, keys)
		require.Error(t, err)
		assert.Contains(t, err.Error(), "LOGRES_CLIENT_SECRET")
		assert.Contains(t, err.Error(), "nothing was written")
		assert.NotContains(t, err.Error(), "zq")
		assert.NoFileExists(t, fresh)

		existing := filepath.Join(dir, "existing.env")
		require.NoError(t, os.WriteFile(existing, []byte("A=b\n"), 0o600))
		require.Error(t, writeFrameworkEnv(&bytes.Buffer{}, existing, keys))
		assert.Equal(t, "A=b\n", readFileForTest(t, existing))
	}
}

// The layout is the YAML one exactly when config/application.yaml exists.
func TestDetectFrameworkLayout(t *testing.T) {
	t.Parallel()
	root := t.TempDir()
	assert.Equal(t, layoutEnv, detectFrameworkLayout(root))
	assert.Equal(t, envLocalRel, layoutEnv.localFileRel())

	require.NoError(t, os.MkdirAll(filepath.Join(root, "config"), 0o755))
	require.NoError(t, os.WriteFile(filepath.Join(root, "config", "application-local.yaml"), []byte("a: b\n"), 0o600))
	assert.Equal(t, layoutEnv, detectFrameworkLayout(root), "only application.yaml decides")

	require.NoError(t, os.WriteFile(filepath.Join(root, "config", "application.yaml"), []byte("a: b\n"), 0o600))
	assert.Equal(t, layoutYAML, detectFrameworkLayout(root))
	assert.Equal(t, secretsLocalRel, layoutYAML.localFileRel())
}

// The layout picks the file, the names and the hints.
func TestFrameworkInitKeyNames(t *testing.T) {
	t.Parallel()
	assert.Equal(t, "flowcatalyst.client-secret", frameworkInit{layout: layoutYAML}.keyName(fwKeyClientSecret))
	assert.Equal(t, "LOGRES_CLIENT_SECRET", frameworkInit{layout: layoutEnv}.keyName(fwKeyClientSecret))

	dir := t.TempDir()
	envPath := filepath.Join(dir, ".env.local")
	require.NoError(t, writeFrameworkEnv(&bytes.Buffer{}, envPath, testFrameworkKeys))
	assert.Equal(t, "test-db-value", frameworkInit{layout: layoutEnv}.read(envPath, fwKeyDBPassword))
	yamlPath := filepath.Join(dir, "secrets.local.yaml")
	writeSecretsForTest(t, yamlPath, testFrameworkKeys)
	assert.Equal(t, "test-db-value", frameworkInit{layout: layoutYAML}.read(yamlPath, fwKeyDBPassword))
}
