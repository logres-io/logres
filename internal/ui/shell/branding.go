package shell

import (
	"fmt"
	"math"
	"net/http"
	"net/url"
	"regexp"
	"strconv"
	"strings"
)

// logoHost is a host (and port) that may be written into a CSP source: letters,
// digits, dots and hyphens, an optional port. Anything else (a ';', a quote,
// a space) could add a directive, so such a logo is not allowed by origin.
var logoHost = regexp.MustCompile(`^[A-Za-z0-9.-]{1,253}(:[0-9]{1,5})?$`)

// logoOrigin is the https origin of a remote logo URL ("https://cdn.example"),
// "" for a same-site path, a data URL or anything that is not plain https.
func logoOrigin(raw string) string {
	if !strings.HasPrefix(strings.ToLower(raw), "https://") {
		return ""
	}
	u, err := url.Parse(raw)
	if err != nil || u.Scheme != "https" || u.User != nil || !logoHost.MatchString(u.Host) {
		return ""
	}
	return "https://" + strings.ToLower(u.Host)
}

// allowLogoOrigin widens the page policy's img-src (guard.SecurityHeaders:
// img-src 'self' data:) by the remote logo's origin, and nothing else, so the
// sidebar can load a logo the theme serves from its own host, as the SPA's
// sidebar does. A page without a remote logo keeps the policy as it is.
func allowLogoOrigin(w http.ResponseWriter, logoURL string) {
	origin := logoOrigin(logoURL)
	if origin == "" {
		return
	}
	h := w.Header()
	if csp := h.Get("Content-Security-Policy"); csp != "" {
		h.Set("Content-Security-Policy", strings.Replace(csp, "img-src 'self' data:", "img-src 'self' data: "+origin, 1))
	}
}

// normalizeHexColor accepts strictly #rgb or #rrggbb hex colours and returns
// the canonical lowercase #rrggbb plus its RGB channels. Rejecting anything
// else guarantees themeOverrideCSS can never inject arbitrary CSS.
func normalizeHexColor(raw string) (string, uint8, uint8, uint8, bool) {
	s := strings.TrimSpace(raw)
	if !strings.HasPrefix(s, "#") {
		return "", 0, 0, 0, false
	}
	h := s[1:]
	if len(h) == 3 {
		h = string([]byte{h[0], h[0], h[1], h[1], h[2], h[2]})
	}
	if len(h) != 6 {
		return "", 0, 0, 0, false
	}
	v, err := strconv.ParseUint(h, 16, 32)
	if err != nil {
		return "", 0, 0, 0, false
	}
	r := uint8(v >> 16)
	g := uint8((v >> 8) & 0xff)
	b := uint8(v & 0xff)
	return fmt.Sprintf("#%02x%02x%02x", r, g, b), r, g, b, true
}

// relLuminance computes WCAG 2.1 relative luminance in [0, 1].
func relLuminance(r, g, b uint8) float64 {
	lin := func(c uint8) float64 {
		v := float64(c) / 255.0
		if v <= 0.03928 {
			return v / 12.92
		}
		return math.Pow((v+0.055)/1.055, 2.4)
	}
	return 0.2126*lin(r) + 0.7152*lin(g) + 0.0722*lin(b)
}

func contrastInk(r, g, b uint8) string {
	if relLuminance(r, g, b) > 0.42 {
		return "#111312"
	}
	return "#ffffff"
}

// themeOverrideCSS builds a small :root / .dark CSS token block that applies
// the platform's configured Theme Settings colours over platform.css's default
// Logres palette. Returns "" when no valid custom colour is set.
func themeOverrideCSS(c ThemeColors) string {
	prim, pr, pg, pb, hasPrim := normalizeHexColor(c.Primary)
	acc, ar, ag, ab, hasAcc := normalizeHexColor(c.Accent)
	bg, br, bgG, bb, hasBg := normalizeHexColor(c.Background)
	if !hasPrim && !hasAcc && !hasBg {
		return ""
	}

	var light, dark strings.Builder

	// Sidebar & topbar background (always kept dark enough for white ink).
	var lightSidebar, darkSidebar string
	switch {
	case hasPrim && relLuminance(pr, pg, pb) < 0.25:
		lightSidebar = prim
	case hasBg && relLuminance(br, bgG, bb) < 0.25:
		lightSidebar = bg
	case hasPrim:
		lightSidebar = fmt.Sprintf("color-mix(in oklab, %s 28%%, #111312)", prim)
	}
	if lightSidebar != "" {
		if hasBg && relLuminance(br, bgG, bb) < 0.25 {
			darkSidebar = bg
		} else {
			darkSidebar = fmt.Sprintf("color-mix(in oklab, %s 72%%, black)", lightSidebar)
		}
		fmt.Fprintf(&light, "--sidebar:%s;--fc-sidebar-background:%s;--fc-topbar-background:%s;", lightSidebar, lightSidebar, lightSidebar)
		fmt.Fprintf(&dark, "--sidebar:%s;--fc-sidebar-background:%s;--fc-topbar-background:%s;", darkSidebar, darkSidebar, darkSidebar)
	}

	// Surface neutrals (page canvas, table header/stripes, .fc-json, row hover
	// and dividers): replace logres.css's warm stone tints with clean neutrals
	// subtly harmonised with the tenant's brand colour.
	surfaceBase := ""
	switch {
	case hasPrim:
		surfaceBase = prim
	case hasBg:
		surfaceBase = bg
	case hasAcc:
		surfaceBase = acc
	}
	if surfaceBase != "" {
		darkBase := darkSidebar
		if darkBase == "" {
			darkBase = fmt.Sprintf("color-mix(in oklab, %s 28%%, #0b0f14)", surfaceBase)
		}
		fmt.Fprintf(&light,
			"--background:color-mix(in srgb, %s 2.5%%, white);--subtle:color-mix(in srgb, %s 3.5%%, white);--fc-hover:color-mix(in srgb, %s 6%%, white);--fc-row-rule:color-mix(in srgb, %s 8%%, white);--border:color-mix(in srgb, %s 12%%, white);--fc-secondary-bg:color-mix(in srgb, %s 7%%, white);--fc-secondary-bg-hover:color-mix(in srgb, %s 11%%, white);--fc-outline-border:color-mix(in srgb, %s 20%%, white);--fc-outline-border-hover:color-mix(in srgb, %s 42%%, white);--fc-code-block-bg:color-mix(in srgb, %s 88%%, black);",
			surfaceBase, surfaceBase, surfaceBase, surfaceBase, surfaceBase, surfaceBase, surfaceBase, surfaceBase, surfaceBase, surfaceBase,
		)
		fmt.Fprintf(&dark,
			"--background:color-mix(in srgb, %s 55%%, #0b0f14);--card:color-mix(in srgb, %s 65%%, #12171e);--popover:color-mix(in srgb, %s 72%%, #181f28);--subtle:color-mix(in srgb, %s 75%%, #161d26);--fc-surface:color-mix(in srgb, %s 65%%, #12171e);--fc-hover:color-mix(in srgb, %s 82%%, #1f2936);--fc-row-rule:color-mix(in srgb, %s 82%%, #1f2936);--border:color-mix(in srgb, %s 80%%, #2c3a4b);--fc-secondary-bg:color-mix(in srgb, %s 85%%, #24303f);--fc-secondary-bg-hover:color-mix(in srgb, %s 85%%, #2f3e50);--fc-outline-border:color-mix(in srgb, %s 65%%, #485b70);--fc-outline-border-hover:color-mix(in srgb, %s 50%%, #6b7f96);--fc-code-block-bg:color-mix(in srgb, %s 70%%, black);",
			darkBase, darkBase, darkBase, darkBase, darkBase, darkBase, darkBase, darkBase, darkBase, darkBase, darkBase, darkBase, darkBase,
		)
	}

	// Primary action, links, active nav highlight, focus ring, and primary tints.
	// Theme Settings labels AccentColor as "Button and link color"; if only
	// PrimaryColor is customised, fall back to it.
	btnHex, br2, bg2, bb2, hasBtn := acc, ar, ag, ab, hasAcc
	if !hasBtn && hasPrim {
		btnHex, br2, bg2, bb2, hasBtn = prim, pr, pg, pb, true
	}
	if hasBtn {
		fg := contrastInk(br2, bg2, bb2)
		fmt.Fprintf(&light,
			"--primary:%s;--primary-hover:color-mix(in oklab, %s 84%%, black);--primary-foreground:%s;--ring:%s;--fc-focus-ring:%s;--fc-primary-tint:color-mix(in srgb, %s 10%%, white);--fc-tag-primary-bg:color-mix(in srgb, %s 14%%, white);--fc-tag-primary-fg:color-mix(in oklab, %s 78%%, black);--sidebar-primary:color-mix(in oklab, %s 68%%, white);--sidebar-primary-foreground:%s;--sidebar-ring:color-mix(in oklab, %s 68%%, white);--fc-sidebar-accent:color-mix(in oklab, %s 68%%, white);--fc-avatar-background:%s;",
			btnHex, btnHex, fg, btnHex, btnHex, btnHex, btnHex, btnHex, btnHex, fg, btnHex, btnHex, btnHex,
		)
		fmt.Fprintf(&dark,
			"--primary:color-mix(in oklab, %s 76%%, white);--primary-hover:color-mix(in oklab, %s 62%%, white);--primary-foreground:%s;--ring:color-mix(in oklab, %s 72%%, white);--fc-focus-ring:color-mix(in oklab, %s 72%%, white);--fc-primary-tint:color-mix(in srgb, %s 18%%, transparent);--fc-tag-primary-bg:color-mix(in srgb, %s 22%%, transparent);--fc-tag-primary-fg:color-mix(in oklab, %s 55%%, white);--sidebar-primary:color-mix(in oklab, %s 68%%, white);--sidebar-primary-foreground:%s;--sidebar-ring:color-mix(in oklab, %s 68%%, white);--fc-sidebar-accent:color-mix(in oklab, %s 68%%, white);--fc-avatar-background:%s;",
			btnHex, btnHex, fg, btnHex, btnHex, btnHex, btnHex, btnHex, btnHex, fg, btnHex, btnHex, btnHex,
		)
	}

	var out strings.Builder
	if light.Len() > 0 {
		out.WriteString(":root{")
		out.WriteString(light.String())
		out.WriteString("}")
	}
	if dark.Len() > 0 {
		out.WriteString(".dark{")
		out.WriteString(dark.String())
		out.WriteString("}")
	}
	return out.String()
}
