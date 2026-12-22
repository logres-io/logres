package io.flowcatalyst.ingestor.functions.http;

import java.net.InetAddress;
import java.net.UnknownHostException;
import java.util.ArrayList;
import java.util.List;
import java.util.regex.Pattern;
import org.jspecify.annotations.Nullable;

/// The proxies (CIDR prefixes) whose `X-Forwarded-For` the public entry believes, and the caller's address that
/// follows from them: the rule of the Go runner's `clientAddr` (`internal/functions/runner/public.go`). Walking back
/// from the connection's peer, each trusted hop may name the one before it; the first untrusted address is the
/// caller. With no trusted proxies (the default) the caller is the peer, whatever the header says.
///
/// Only address literals are parsed: nothing here ever resolves a name.
public final class TrustedProxies {

    /// No proxy is trusted.
    public static final TrustedProxies NONE = new TrustedProxies(List.of());

    private static final Pattern IPV4 = Pattern.compile("\\d{1,3}(\\.\\d{1,3}){3}");
    private static final Pattern IPV6 = Pattern.compile("[0-9A-Fa-f:.]*:[0-9A-Fa-f:.]*");

    private record Prefix(byte[] network, int bits) {
        boolean contains(byte[] address) {
            if (address.length != network.length) {
                return false;
            }
            int full = bits / 8;
            for (int i = 0; i < full; i++) {
                if (address[i] != network[i]) {
                    return false;
                }
            }
            int rest = bits % 8;
            if (rest == 0) {
                return true;
            }
            int mask = (0xFF << (8 - rest)) & 0xFF;
            return (address[full] & mask) == (network[full] & mask);
        }
    }

    private final List<Prefix> prefixes;

    private TrustedProxies(List<Prefix> prefixes) {
        this.prefixes = prefixes;
    }

    /// Parses CIDR prefixes (`10.0.0.0/8`, `fd00::/8`); a bare address is a single host. Blank entries are skipped.
    ///
    /// @throws IllegalArgumentException naming the first entry that is not an address literal or prefix
    public static TrustedProxies parse(List<String> cidrs) {
        List<Prefix> out = new ArrayList<>();
        for (String raw : cidrs) {
            String s = raw.strip();
            if (s.isEmpty()) {
                continue;
            }
            int slash = s.indexOf('/');
            String addressText = slash < 0 ? s : s.substring(0, slash);
            byte @Nullable [] address = literal(addressText);
            if (address == null) {
                throw new IllegalArgumentException("not an IP address or CIDR prefix: " + s);
            }
            int bits = address.length * 8;
            if (slash >= 0) {
                try {
                    bits = Integer.parseInt(s.substring(slash + 1));
                } catch (NumberFormatException e) {
                    throw new IllegalArgumentException("not an IP address or CIDR prefix: " + s);
                }
                if (bits < 0 || bits > address.length * 8) {
                    throw new IllegalArgumentException("prefix length out of range: " + s);
                }
            }
            out.add(new Prefix(address, bits));
        }
        return out.isEmpty() ? NONE : new TrustedProxies(List.copyOf(out));
    }

    public boolean isEmpty() {
        return prefixes.isEmpty();
    }

    /// Whether `address` (a literal) is inside a trusted prefix. Anything that is not a literal is untrusted.
    public boolean trusts(String address) {
        byte @Nullable [] bytes = literal(address.strip());
        if (bytes == null) {
            return false;
        }
        for (Prefix p : prefixes) {
            if (p.contains(bytes)) {
                return true;
            }
        }
        return false;
    }

    /// The caller's address on the public entry.
    ///
    /// @param peer          the connection's peer address
    /// @param forwardedFor  the `X-Forwarded-For` header's values, in order
    public String clientAddress(String peer, List<String> forwardedFor) {
        if (prefixes.isEmpty() || !trusts(peer)) {
            return peer;
        }
        List<String> hops = new ArrayList<>();
        for (String value : forwardedFor) {
            for (String hop : value.split(",", -1)) {
                hops.add(hop.strip());
            }
        }
        String address = peer;
        for (int i = hops.size() - 1; i >= 0; i--) {
            address = hops.get(i);
            if (!trusts(address)) {
                return address;
            }
        }
        return address;
    }

    /// The bytes of an IPv4 or IPv6 literal (an IPv4-mapped IPv6 address as its IPv4 bytes), or `null`. The pattern
    /// check comes first so that [InetAddress#getByName] never sees a host name.
    private static byte @Nullable [] literal(String s) {
        String text = s;
        if (text.startsWith("[") && text.endsWith("]")) {
            text = text.substring(1, text.length() - 1);
        }
        if (IPV4.matcher(text).matches()) {
            // Parsed here: InetAddress would look up a dotted quad it cannot read (999.1.1.1) as a host name.
            String[] parts = text.split("\\.");
            byte[] out = new byte[4];
            for (int i = 0; i < 4; i++) {
                int octet = Integer.parseInt(parts[i]);
                if (octet > 255) {
                    return null;
                }
                out[i] = (byte) octet;
            }
            return out;
        }
        if (!IPV6.matcher(text).matches()) {
            return null;
        }
        // An IPv6 literal (it contains a colon) is never looked up: an invalid one is an UnknownHostException.
        try {
            return InetAddress.getByName(text).getAddress();
        } catch (UnknownHostException | SecurityException e) {
            return null;
        }
    }
}
