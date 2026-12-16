package uiassets

import (
	"crypto/sha256"
	"encoding/hex"
	"io/fs"
	"net/http"
	"net/http/httptest"
	"os"
	"path/filepath"
	"regexp"
	"sort"
	"strings"
	"testing"

	"github.com/flowcatalyst/framework/go/ui/kit"
)

// fc-webauthn.js must be the recorded tools/vendor-webauthn build.
func TestWebAuthnBundleIsPinned(t *testing.T) {
	body, err := os.ReadFile("static/fc-webauthn.js")
	if err != nil {
		t.Fatal(err)
	}
	sum := sha256.Sum256(body)
	if got := hex.EncodeToString(sum[:]); got != WebAuthnSHA256 {
		t.Errorf("fc-webauthn.js sha256 = %s, want %s (see docs/ui/README.md, Islands)", got, WebAuthnSHA256)
	}
}

// The module's files and the platform's are all served under the platform prefix.
func TestInstanceServesModuleAndPlatformFiles(t *testing.T) {
	for _, name := range []string{"platform.css", "fc-webauthn.js", "LICENSE-webauthn.md", "kit.css", "datastar.js", "lucide-sprite.svg", "mermaid.min.js", "fc-diagram.js", "fc-code-editor.js"} {
		u := URL(name)
		if !strings.HasPrefix(u, Prefix+name+"?v=") {
			t.Errorf("URL(%s) = %q", name, u)
			continue
		}
		rec := httptest.NewRecorder()
		Handler().ServeHTTP(rec, httptest.NewRequest(http.MethodGet, u, nil))
		if rec.Code != http.StatusOK || rec.Body.Len() == 0 {
			t.Errorf("GET %s: %d, %d bytes", u, rec.Code, rec.Body.Len())
		}
	}
	if SpriteURL() != Prefix+"lucide-sprite.svg" {
		t.Errorf("SpriteURL = %q", SpriteURL())
	}
}

// platform.css is the built stylesheet (not the empty placeholder) and has the
// kit's theme and a class only the platform's pages use.
func TestPlatformStylesheetIsBuilt(t *testing.T) {
	body, err := os.ReadFile("static/platform.css")
	if err != nil {
		t.Fatal(err)
	}
	if len(body) < 20000 {
		t.Fatalf("platform.css is %d bytes: run make ui-kit-sync", len(body))
	}
}

// platform.css carries the platform's own look (theme/logres.css, imported
// after the kit's theme by scripts/ui-kit-sync.sh): the Logres primary colour
// in both modes, and the button rules. A sync that drops the import would
// silently return the console to the kit's defaults.
func TestPlatformStylesheetHasTheLogresLook(t *testing.T) {
	body, err := os.ReadFile("static/platform.css")
	if err != nil {
		t.Fatal(err)
	}
	css := string(body)
	for _, want := range []string{
		"--primary:#0f5132",                         // light primary: the brand's deep green
		"--primary:#10b981",                         // dark primary: the brand's emerald
		"--fc-sidebar-background:#131816",           // the ink shell
		".fc-btn[aria-current]",                     // the chosen one of a set
		".fc-toolbar-state>.fc-btn-primary-outline", // Filters is neutral until a filter is set
		".select-none.border-border",                // the kit Button's outline
		"select.h-9.appearance-none",                // kit Select base-select single-line clip
	} {
		if !strings.Contains(css, want) {
			t.Errorf("platform.css lacks %q: is theme/logres.css still imported by scripts/ui-kit-sync.sh? (run make ui-kit-sync)", want)
		}
	}
}

// theme/logres.css restyles the kit's Button component by the utility classes
// the kit writes (it has no class of its own to select by). If the kit stops
// writing them, the rules match nothing and the buttons lose their border
// without any error: this fails first.
func TestLogresLookSelectorsMatchTheKitsButtons(t *testing.T) {
	has := func(classes string, want ...string) bool {
		have := map[string]bool{}
		for c := range strings.FieldsSeq(classes) {
			have[c] = true
		}
		for _, w := range want {
			if !have[w] {
				return false
			}
		}
		return true
	}
	if c := kit.ButtonClasses(kit.ButtonOutline, kit.ButtonMd); !has(c, "select-none", "border-border") {
		t.Errorf("kit outline button classes = %q: theme/logres.css selects it by .select-none.border-border", c)
	}
	ghost := kit.ButtonClasses(kit.ButtonGhost, kit.ButtonMd)
	if !has(ghost, "select-none", "border-transparent", "text-foreground") {
		t.Errorf("kit ghost button classes = %q: theme/logres.css selects a dialog's Cancel by .select-none.border-transparent.text-foreground", ghost)
	}
	// The solid variants must not match either selector.
	for _, v := range []kit.ButtonVariant{kit.ButtonPrimary, kit.ButtonDestructive} {
		c := kit.ButtonClasses(v, kit.ButtonMd)
		if has(c, "border-border") || has(c, "border-transparent", "text-foreground") {
			t.Errorf("kit %s button classes = %q: they match a neutral-button selector of theme/logres.css", v, c)
		}
	}
}

// Every icon the UI names must be in the sprite: a missing symbol renders as
// an empty box, silently.
func TestEveryIconUsedIsInTheSprite(t *testing.T) {
	uses := regexp.MustCompile(`(?:[Ii]con: |IconProps\{Name: )"([a-z0-9-]+)"`)
	missing := map[string][]string{}
	seen := 0
	err := filepath.WalkDir("..", func(p string, d fs.DirEntry, err error) error {
		if err != nil {
			return err
		}
		if d.IsDir() && (d.Name() == "testdata" || d.Name() == "uiassets") {
			return filepath.SkipDir
		}
		if d.IsDir() || strings.HasSuffix(p, "_templ.go") || strings.HasSuffix(p, "_test.go") ||
			(!strings.HasSuffix(p, ".templ") && !strings.HasSuffix(p, ".go")) {
			return nil
		}
		src, err := os.ReadFile(p)
		if err != nil {
			return err
		}
		for _, m := range uses.FindAllStringSubmatch(string(src), -1) {
			seen++
			if !HasIcon(m[1]) {
				missing[m[1]] = append(missing[m[1]], p)
			}
		}
		return nil
	})
	if err != nil {
		t.Fatal(err)
	}
	if seen < 40 {
		t.Fatalf("found only %d icon references; the scan pattern is broken", seen)
	}
	var names []string
	for n, files := range missing {
		names = append(names, n+" ("+strings.Join(files, ", ")+")")
	}
	sort.Strings(names)
	if len(names) > 0 {
		t.Fatalf("icons not in the sprite (add them to the framework kit's icons): %s", strings.Join(names, "; "))
	}
}
