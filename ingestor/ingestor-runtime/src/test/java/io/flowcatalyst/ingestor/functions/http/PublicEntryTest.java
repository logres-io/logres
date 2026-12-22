package io.flowcatalyst.ingestor.functions.http;

import static org.assertj.core.api.Assertions.assertThat;

import io.logres.seroni.auth.PlatformTokens;
import io.logres.seroni.http.Routes;
import io.logres.seroni.http.TestClient;
import io.logres.seroni.http.TestResponse;
import io.flowcatalyst.ingestor.functions.Fx;
import io.flowcatalyst.ingestor.functions.Harness;
import io.flowcatalyst.ingestor.functions.control.Control;
import java.time.Duration;
import java.time.InstantSource;
import java.util.List;
import org.junit.jupiter.api.AfterEach;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.Timeout;

/// The public entry end to end through a real host: routes from the desired document, Host and path-prefix routing to
/// the live version or a route's alias, the prefix stripped, `isPublic` and the caller's address through the trusted
/// proxies, each endpoint's own auth, and nothing but routes reachable (the Go runner's `TestPublicEntry`).
@Timeout(value = 60, threadMode = Timeout.ThreadMode.SEPARATE_THREAD)
class PublicEntryTest {

    static final String ADDRESS = "app.multi";

    Harness h;
    TestClient pub;
    Fx.Jar jar;

    @BeforeEach
    void start() {
        h = new Harness();
        jar = MultiFunction.jar();
        h.plane.addArtifact(jar);
        push(1, List.of(
                new Control.Route("api.acme.com", "/", ADDRESS, "", List.of()),
                new Control.Route("api.acme.com", "/v2", ADDRESS, "qa", List.of()),
                new Control.Route("Other.Acme.com.", "/hello/", ADDRESS, null, List.of("qa"))));
        PlatformTokens tokens = PlatformTokens.createAllowingPlainHttp(h.platform.issuer(), Duration.ofSeconds(5), InstantSource.system());
        FunctionListener listener = new FunctionListener(h.reconciler, tokens, h.clock, h.failureLog,
                TrustedProxies.parse(List.of("10.0.0.0/8")));
        Routes routes = new Routes();
        listener.installPublic(routes);
        pub = TestClient.of(routes);
    }

    @AfterEach
    void stop() {
        h.close();
    }

    private void push(long revision, List<Control.Route> routes) {
        Control.FunctionDoc fn = Fx.function("fn_1", ADDRESS)
                .webhookSecret("whsec_test")
                .version(Fx.version(1, jar, MultiFunction.describe(), "live"))
                .version(Fx.version(2, jar, MultiFunction.describe(), "alias:qa"))
                .build();
        h.plane.push(new Control.Desired("default", revision, null, List.of(fn), routes));
        h.reconcile();
    }

    private TestResponse echo(String host, String path) {
        return pub.post(path).header("Host", host).remoteAddress("203.0.113.9").body("x").send();
    }

    private static String errorCode(TestResponse r) {
        return r.tree().path("error").asString("");
    }

    @Test
    void theRootRouteReachesTheLiveVersionAsAPublicCall() {
        TestResponse r = echo("api.acme.com", "/echo");

        assertThat(r.status()).isEqualTo(200);
        assertThat(r.tree().path("version").asInt()).isEqualTo(1);
        assertThat(r.tree().path("path").asString()).isEqualTo("/echo");
        assertThat(r.tree().path("public").asBoolean()).isTrue();
        assertThat(r.tree().path("host").asString()).isEqualTo("api.acme.com");
        assertThat(r.tree().path("remote").asString()).isEqualTo("203.0.113.9");
    }

    @Test
    void theLongestPrefixReachesItsAliasWithThePrefixStripped() {
        TestResponse r = echo("api.acme.com:443", "/v2/echo");

        assertThat(r.status()).isEqualTo(200);
        assertThat(r.tree().path("version").asInt()).isEqualTo(2);
        assertThat(r.tree().path("path").asString()).isEqualTo("/echo");
    }

    @Test
    void hostsAreCaseInsensitiveAndPrefixesMatchWholeSegments() {
        assertThat(echo("other.acme.com", "/hello/echo").tree().path("path").asString()).isEqualTo("/echo");
        assertThat(errorCode(echo("other.acme.com", "/helloworld"))).isEqualTo("ROUTE_NOT_FOUND");
    }

    @Test
    void anOptedInAliasPrefixHostReachesTheAlias() {
        TestResponse r = echo("qa-other.acme.com", "/hello/echo");

        assertThat(r.status()).isEqualTo(200);
        assertThat(r.tree().path("version").asInt()).isEqualTo(2);
    }

    @Test
    void anUnknownHostIs404RouteNotFound() {
        TestResponse r = echo("unknown.com", "/echo");

        assertThat(r.status()).isEqualTo(404);
        assertThat(errorCode(r)).isEqualTo("ROUTE_NOT_FOUND");
    }

    @Test
    void thePrivatePathFormIsNotAWayIn() {
        // `/` on api.acme.com covers it, so it reaches the function, whose router has no such endpoint.
        TestResponse r = echo("api.acme.com", "/fn/app.multi@v2/echo");

        assertThat(r.status()).isEqualTo(404);
        assertThat(errorCode(r)).isEqualTo("ROUTE_NOT_FOUND");
    }

    @Test
    void eachEndpointKeepsItsOwnAuth() {
        TestResponse me = pub.get("/me").header("Host", "api.acme.com").send();
        assertThat(me.status()).isEqualTo(401);

        TestResponse hook = pub.post("/hook").header("Host", "api.acme.com").body("{}").send();
        assertThat(hook.status()).isEqualTo(401);
        assertThat(errorCode(hook)).isEqualTo("INVALID_SIGNATURE");
    }

    @Test
    void theCallerAddressFollowsTheTrustedProxies() {
        TestResponse viaProxy = pub.post("/echo").header("Host", "api.acme.com").remoteAddress("10.0.0.5")
                .header("X-Forwarded-For", "6.6.6.6, 1.2.3.4, 10.0.0.9").body("x").send();
        assertThat(viaProxy.tree().path("remote").asString()).isEqualTo("1.2.3.4");

        TestResponse spoofed = pub.post("/echo").header("Host", "api.acme.com").remoteAddress("203.0.113.9")
                .header("X-Forwarded-For", "1.2.3.4").body("x").send();
        assertThat(spoofed.tree().path("remote").asString()).isEqualTo("203.0.113.9");
    }

    @Test
    void thePrivateEntryIsUnchanged() {
        TestResponse r = h.http.post("/fn/app.multi/echo").header("Host", "api.acme.com").body("x").send();

        assertThat(r.status()).isEqualTo(200);
        assertThat(r.tree().path("public").asBoolean()).isFalse();
    }

    @Test
    void aNewDocumentSwapsTheRoutes() {
        push(2, List.of(new Control.Route("new.acme.com", "/", ADDRESS, "", List.of())));

        assertThat(errorCode(echo("api.acme.com", "/echo"))).isEqualTo("ROUTE_NOT_FOUND");
        assertThat(echo("new.acme.com", "/echo").status()).isEqualTo(200);
    }
}
