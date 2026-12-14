// Package envutil holds the shared environment-variable parsing helpers
// the per-package FromEnv constructors use. Each helper preserves the
// exact semantics of the local clone it replaced — defaults on parse
// failure, never on principle. The full variable reference lives in
// docs/environment-variables.md.
//
// Dual-prefix resolution: every FC_* and FLOWCATALYST_* variable accepts its
// canonical LOGRES_* equivalent first, falling back to the legacy prefix with
// a one-time deprecation warning so existing production deployments upgrade
// with zero breaking env changes.
package envutil

import (
	"log/slog"
	"os"
	"strconv"
	"strings"
	"sync"
)

var warnedLegacy sync.Map // map[string]struct{}

func warnLegacyOnce(legacy, canonical string) {
	if _, loaded := warnedLegacy.LoadOrStore(legacy, struct{}{}); !loaded {
		slog.Warn("legacy environment variable is set; migrate to the LOGRES_* equivalent",
			"legacy", legacy,
			"canonical", canonical,
		)
	}
}

// ResetLegacyWarnings clears the one-shot legacy warning cache (for tests).
func ResetLegacyWarnings() {
	warnedLegacy.Range(func(k, _ any) bool {
		warnedLegacy.Delete(k)
		return true
	})
}

// Lookup returns the variable's value, resolving LOGRES_* ahead of legacy
// FC_* and FLOWCATALYST_* equivalents. An empty LOGRES_* value falls through
// to a non-empty legacy variable so empty container env stubs never mask a
// configured fallback.
func Lookup(name string) (string, bool) {
	switch {
	case strings.HasPrefix(name, "FC_"):
		canonical := "LOGRES_" + name[len("FC_"):]
		if v, ok := os.LookupEnv(canonical); ok && v != "" {
			return v, true
		}
		if v, ok := os.LookupEnv(name); ok && v != "" {
			warnLegacyOnce(name, canonical)
			return v, true
		}
		if v, ok := os.LookupEnv(canonical); ok {
			return v, true
		}
		return os.LookupEnv(name)

	case strings.HasPrefix(name, "FLOWCATALYST_"):
		canonical := "LOGRES_" + name[len("FLOWCATALYST_"):]
		if v, ok := os.LookupEnv(canonical); ok && v != "" {
			return v, true
		}
		if v, ok := os.LookupEnv(name); ok && v != "" {
			warnLegacyOnce(name, canonical)
			return v, true
		}
		if v, ok := os.LookupEnv(canonical); ok {
			return v, true
		}
		return os.LookupEnv(name)

	case strings.HasPrefix(name, "LOGRES_"):
		suffix := name[len("LOGRES_"):]
		if v, ok := os.LookupEnv(name); ok && v != "" {
			return v, true
		}
		for _, legacy := range []string{"FC_" + suffix, "FLOWCATALYST_" + suffix} {
			if v, ok := os.LookupEnv(legacy); ok && v != "" {
				warnLegacyOnce(legacy, name)
				return v, true
			}
		}
		return os.LookupEnv(name)

	default:
		return os.LookupEnv(name)
	}
}

// Get returns the variable's value (with LOGRES_* / FC_* / FLOWCATALYST_*
// dual-prefix resolution), or "" when unset.
func Get(name string) string {
	v, _ := Lookup(name)
	return v
}

// Or returns the variable's value, or def when unset/empty.
func Or(name, def string) string {
	if v := Get(name); v != "" {
		return v
	}
	return def
}

// Bool parses a boolean env var ("1", "true", "yes", "on" / "0", "false",
// "no", "off"), returning def when unset or unparseable.
func Bool(name string, def bool) bool {
	if v := Get(name); v != "" {
		switch strings.ToLower(strings.TrimSpace(v)) {
		case "1", "true", "yes", "on":
			return true
		case "0", "false", "no", "off":
			return false
		}
	}
	return def
}

// Int parses the variable as an int, returning def when unset or
// unparseable.
func Int(name string, def int) int {
	if v, err := strconv.Atoi(Get(name)); err == nil {
		return v
	}
	return def
}

// Uint32 parses the variable as a uint32, returning def when unset,
// unparseable, or out of range.
func Uint32(name string, def uint32) uint32 {
	if v, err := strconv.ParseUint(Get(name), 10, 32); err == nil {
		return uint32(v)
	}
	return def
}

// Uint parses the variable as a uint64 in ok-form: (0, false) when
// unset or unparseable.
func Uint(name string) (uint64, bool) {
	v := Get(name)
	if v == "" {
		return 0, false
	}
	n, err := strconv.ParseUint(v, 10, 64)
	if err != nil {
		return 0, false
	}
	return n, true
}
