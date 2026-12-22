package io.flowcatalyst.ingestor.functions.http;

import io.flowcatalyst.ingestor.functions.control.Control;
import java.util.ArrayList;
import java.util.Comparator;
import java.util.HashMap;
import java.util.List;
import java.util.Locale;
import java.util.Map;
import org.jspecify.annotations.Nullable;

/// The pool's public routes by hostname, longest path prefix first: the public entry's table, with the matching rules
/// of the Go runner (`internal/functions/runner/public.go`, `routeTable.match`).
///
/// An exact host match wins. Failing that, if the host's first label contains a hyphen it is split at the FIRST hyphen
/// into a prefix `p` and the rest; the remainder (the rest plus the other labels) is looked up as the base host, and the
/// matched route serves alias `p` only if it opted in through `aliasPrefixes`. One level only: `qa-staging-myapp.x` is
/// prefix `qa` on base `staging-myapp.x`. A path prefix matches whole segments only.
///
/// Immutable: built once per desired document and swapped whole, so the invoke path reads it without a lock (R3).
public final class PublicRoutes {

    /// No routes: every public request is a `404 ROUTE_NOT_FOUND`.
    public static final PublicRoutes EMPTY = new PublicRoutes(Map.of());

    /// Where a public request goes: the function's address, the alias to serve (`null` = live) and the path relative
    /// to the route's prefix.
    public record Match(String address, @Nullable String alias, String path) {
    }

    private record Entry(String prefix, String address, @Nullable String alias, List<String> aliasPrefixes) {
    }

    private final Map<String, List<Entry>> byHost;

    private PublicRoutes(Map<String, List<Entry>> byHost) {
        this.byHost = byHost;
    }

    /// The table for `routes` (`buildRoutes`): hostnames lower-cased without a trailing dot, prefixes normalised to
    /// `/segment[/segment...]` (or `/`).
    public static PublicRoutes of(List<Control.Route> routes) {
        if (routes.isEmpty()) {
            return EMPTY;
        }
        Map<String, List<Entry>> byHost = new HashMap<>();
        for (Control.Route rt : routes) {
            String host = normaliseHost(rt.hostname());
            String prefix = "/" + trimSlashes(rt.pathPrefix());
            String alias = rt.alias() == null || rt.alias().isEmpty() ? null : rt.alias();
            byHost.computeIfAbsent(host, h -> new ArrayList<>()).add(new Entry(prefix, rt.address(), alias, rt.aliasPrefixes()));
        }
        Map<String, List<Entry>> sorted = new HashMap<>();
        byHost.forEach((host, entries) -> {
            entries.sort(Comparator.comparingInt((Entry e) -> e.prefix().length()).reversed());
            sorted.put(host, List.copyOf(entries));
        });
        return new PublicRoutes(Map.copyOf(sorted));
    }

    public boolean isEmpty() {
        return byHost.isEmpty();
    }

    /// The route for `host` (a `Host` header, a port allowed) and `path` (decoded), or `null` when none serves them.
    public @Nullable Match match(@Nullable String host, String path) {
        if (host == null) {
            return null;
        }
        String h = normaliseHost(stripPort(host));
        @Nullable List<Entry> exact = byHost.get(h);
        if (exact != null) {
            // An exact host with no matching path does not fall through to the alias derivation.
            return matchPath(exact, path);
        }
        int dot = h.indexOf('.');
        String first = dot < 0 ? h : h.substring(0, dot);
        int hyphen = first.indexOf('-');
        if (hyphen <= 0 || hyphen == first.length() - 1) {
            return null;
        }
        String p = first.substring(0, hyphen);
        String base = first.substring(hyphen + 1) + (dot < 0 ? "" : h.substring(dot));
        @Nullable List<Entry> entries = byHost.get(base);
        if (entries == null) {
            return null;
        }
        for (Entry e : entries) {
            @Nullable String rel = relative(e.prefix(), path);
            if (rel != null) {
                return e.aliasPrefixes().contains(p) ? new Match(e.address(), p, rel) : null;
            }
        }
        return null;
    }

    /// The longest whole-segment prefix among `entries` (sorted longest first).
    private static @Nullable Match matchPath(List<Entry> entries, String path) {
        for (Entry e : entries) {
            @Nullable String rel = relative(e.prefix(), path);
            if (rel != null) {
                return new Match(e.address(), e.alias(), rel);
            }
        }
        return null;
    }

    /// `path` relative to `prefix`, or `null` when `prefix` does not cover it.
    private static @Nullable String relative(String prefix, String path) {
        if (prefix.equals("/")) {
            return path;
        }
        if (path.equals(prefix)) {
            return "/";
        }
        if (path.startsWith(prefix + "/")) {
            return path.substring(prefix.length());
        }
        return null;
    }

    private static String normaliseHost(String host) {
        String h = host.toLowerCase(Locale.ROOT);
        return h.endsWith(".") ? h.substring(0, h.length() - 1) : h;
    }

    /// The host of a `Host` header (`net.SplitHostPort`'s host when it has a port: `[::1]:443` is `::1`).
    static String stripPort(String host) {
        if (host.startsWith("[")) {
            int end = host.indexOf(']');
            if (end > 0 && end + 1 < host.length() && host.charAt(end + 1) == ':') {
                return host.substring(1, end);
            }
            return host;
        }
        int colon = host.indexOf(':');
        if (colon >= 0 && colon == host.lastIndexOf(':')) {
            return host.substring(0, colon);
        }
        return host;
    }

    private static String trimSlashes(String s) {
        int start = 0;
        int end = s.length();
        while (start < end && s.charAt(start) == '/') {
            start++;
        }
        while (end > start && s.charAt(end - 1) == '/') {
            end--;
        }
        return s.substring(start, end);
    }
}
