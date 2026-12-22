package io.flowcatalyst.ingestor.functions.http;

import static org.assertj.core.api.Assertions.assertThat;

import io.flowcatalyst.ingestor.functions.control.Control;
import java.util.List;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.params.ParameterizedTest;
import org.junit.jupiter.params.provider.CsvSource;

/// The public route table, with the Go runner's vectors (`internal/functions/runner/public_test.go`:
/// `TestPublicEntry`'s routing and `TestRouteTableAliasPrefixes`).
class PublicRoutesTest {

    private static Control.Route route(String host, String prefix, String address, String alias, String... aliasPrefixes) {
        return new Control.Route(host, prefix, address, alias, List.of(aliasPrefixes));
    }

    @Test
    void longestWholeSegmentPrefixWinsAndIsStripped() {
        PublicRoutes t = PublicRoutes.of(List.of(
                route("api.acme.com", "/", "app.hello", ""),
                route("api.acme.com", "/v2", "app.hello", "qa"),
                route("Other.Acme.com.", "/hello/", "app.hello", null)));

        assertThat(t.match("api.acme.com", "/meta")).isEqualTo(new PublicRoutes.Match("app.hello", null, "/meta"));
        assertThat(t.match("api.acme.com:443", "/v2/meta")).isEqualTo(new PublicRoutes.Match("app.hello", "qa", "/meta"));
        assertThat(t.match("api.acme.com", "/v2")).isEqualTo(new PublicRoutes.Match("app.hello", "qa", "/"));
        assertThat(t.match("other.acme.com", "/hello/meta")).isEqualTo(new PublicRoutes.Match("app.hello", null, "/meta"));
        assertThat(t.match("other.acme.com", "/helloworld")).as("whole segments only").isNull();
        assertThat(t.match("unknown.com", "/meta")).isNull();
        assertThat(t.match(null, "/meta")).isNull();
        assertThat(PublicRoutes.EMPTY.match("api.acme.com", "/")).isNull();
    }

    @ParameterizedTest(name = "{0}")
    @CsvSource(delimiter = '|', nullValues = "-", textBlock = """
            exact host is live                                                     | myapp.acme.com             | /x      | app.hello  | -
            opted-in prefix serves the alias                                       | qa-myapp.acme.com          | /x      | app.hello  | qa
            exact host with no matching path does not fall through to derivation  | staging-myapp.acme.com:443 | /x      | -          | -
            second opted-in prefix on a path-matched base                          | staging-myapp.acme.com     | /only/x | app.staged | -
            prefix not opted in                                                    | dev-myapp.acme.com         | /x      | -          | -
            route without prefixes is exact only                                   | qa-closed.acme.com         | /x      | -          | -
            an exact route beats the derivation                                    | qa-exact.acme.com          | /x      | app.exact  | -
            hyphenated base: split at the first hyphen                             | qa-my-app.acme.com         | /x      | app.hyph   | qa
            one level only                                                         | qa-staging-myapp.acme.com  | /x      | -          | -
            no hyphen, no derivation                                               | unknown.acme.com           | /x      | -          | -
            case and trailing dot                                                  | QA-MyApp.Acme.com.         | /x      | app.hello  | qa
            """)
    void aliasPrefixes(String name, String host, String path, String wantAddress, String wantAlias) {
        PublicRoutes t = PublicRoutes.of(List.of(
                route("myapp.acme.com", "/", "app.hello", "", "qa", "staging"),
                route("closed.acme.com", "/", "app.closed", ""),
                route("qa-exact.acme.com", "/", "app.exact", ""),
                route("exact.acme.com", "/", "app.other", "", "qa"),
                route("staging-myapp.acme.com", "/only", "app.staged", ""),
                route("my-app.acme.com", "/", "app.hyph", "", "qa")));

        PublicRoutes.Match m = t.match(host, path);
        if (wantAddress == null) {
            assertThat(m).isNull();
        } else {
            assertThat(m).isNotNull();
            assertThat(m.address()).isEqualTo(wantAddress);
            assertThat(m.alias()).isEqualTo(wantAlias);
        }
    }

    @Test
    void aPortIsStrippedFromTheHost() {
        assertThat(PublicRoutes.stripPort("a.com:8080")).isEqualTo("a.com");
        assertThat(PublicRoutes.stripPort("a.com")).isEqualTo("a.com");
        assertThat(PublicRoutes.stripPort("[::1]:443")).isEqualTo("::1");
        assertThat(PublicRoutes.stripPort("[::1]")).isEqualTo("[::1]");
    }
}
