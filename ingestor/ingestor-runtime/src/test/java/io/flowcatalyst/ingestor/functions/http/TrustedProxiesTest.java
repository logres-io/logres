package io.flowcatalyst.ingestor.functions.http;

import static org.assertj.core.api.Assertions.assertThat;
import static org.assertj.core.api.Assertions.assertThatThrownBy;

import java.util.List;
import org.junit.jupiter.api.Test;

/// The caller's address on the public entry, with the Go runner's vectors (`TestClientAddr`).
class TrustedProxiesTest {

    private final TrustedProxies tenSlashEight = TrustedProxies.parse(List.of("10.0.0.0/8"));

    @Test
    void theGoRunnersCases() {
        assertThat(tenSlashEight.clientAddress("203.0.113.9", List.of("1.2.3.4"))).as("untrusted peer: header ignored").isEqualTo("203.0.113.9");
        assertThat(tenSlashEight.clientAddress("10.0.0.5", List.of("1.2.3.4"))).as("trusted proxy names the client").isEqualTo("1.2.3.4");
        assertThat(tenSlashEight.clientAddress("10.0.0.5", List.of("6.6.6.6, 1.2.3.4, 10.0.0.9")))
                .as("stop at the first untrusted hop").isEqualTo("1.2.3.4");
    }

    @Test
    void severalHeaderValuesAreOneChain() {
        assertThat(tenSlashEight.clientAddress("10.0.0.5", List.of("6.6.6.6", "1.2.3.4, 10.0.0.9"))).isEqualTo("1.2.3.4");
    }

    @Test
    void anAllTrustedChainEndsAtItsFirstHop() {
        assertThat(tenSlashEight.clientAddress("10.0.0.5", List.of("10.1.1.1, 10.0.0.9"))).isEqualTo("10.1.1.1");
        assertThat(tenSlashEight.clientAddress("10.0.0.5", List.of())).isEqualTo("10.0.0.5");
    }

    @Test
    void noTrustedProxiesMeansThePeer() {
        assertThat(TrustedProxies.NONE.clientAddress("10.0.0.5", List.of("1.2.3.4"))).isEqualTo("10.0.0.5");
        assertThat(TrustedProxies.parse(List.of(" ", ""))).isSameAs(TrustedProxies.NONE);
    }

    @Test
    void ipv6AndMappedAddresses() {
        TrustedProxies t = TrustedProxies.parse(List.of("fd00::/8", "127.0.0.1"));
        assertThat(t.trusts("fd12::1")).isTrue();
        assertThat(t.trusts("fe80::1")).isFalse();
        assertThat(t.trusts("127.0.0.1")).isTrue();
        assertThat(t.trusts("127.0.0.2")).isFalse();
        assertThat(t.trusts("::ffff:127.0.0.1")).as("IPv4-mapped is unmapped").isTrue();
        assertThat(tenSlashEight.trusts("[::ffff:10.1.2.3]")).isTrue();
    }

    @Test
    void namesAndBadLiteralsAreNeverTrustedOrResolved() {
        assertThat(tenSlashEight.trusts("localhost")).isFalse();
        assertThat(tenSlashEight.trusts("999.1.1.1")).isFalse();
        assertThat(tenSlashEight.trusts("")).isFalse();
    }

    @Test
    void aBadEntryIsRefused() {
        assertThatThrownBy(() -> TrustedProxies.parse(List.of("10.0.0.0/33"))).isInstanceOf(IllegalArgumentException.class);
        assertThatThrownBy(() -> TrustedProxies.parse(List.of("proxy.internal"))).isInstanceOf(IllegalArgumentException.class);
        assertThatThrownBy(() -> TrustedProxies.parse(List.of("10.0.0.0/x"))).isInstanceOf(IllegalArgumentException.class);
    }
}
