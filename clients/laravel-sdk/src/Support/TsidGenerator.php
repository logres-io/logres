<?php

declare(strict_types=1);

namespace Logres\Support;

/**
 * TSID (Time-Sorted ID) Generator
 *
 * Generates 13-character Crockford Base32 encoded IDs in the layout the
 * platform and the Seroni frameworks use: the top 42 bits are the
 * milliseconds since the Unix epoch (1970-01-01), then a 12-bit sequence,
 * then 10 random bits. They are:
 * - Time-sorted (newer IDs sort after older ones)
 * - URL-safe, upper case
 * - Readable by the platform, which takes a dispatch job's creation time
 *   from its id and treats a repeated id as the same job
 *
 * Releases before 2026-12-19 counted from 2020-01-01 (odan/tsid's epoch).
 * Every id made now is larger than every id made then, so ids still sort in
 * time order across the change; {@see getTimestamp()} reads both.
 */
class TsidGenerator
{
    /** Milliseconds of 2020-01-01T00:00:00Z: the epoch of ids made before the switch. */
    private const LEGACY_EPOCH_MS = 1577836800000;

    /** Crockford base 32, upper case. */
    private const ALPHABET = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';

    private const SEQUENCE_BITS = 12;

    private const RANDOM_BITS = 10;

    private const SEQUENCE_MASK = (1 << self::SEQUENCE_BITS) - 1;

    private static int $lastMs = 0;

    private static int $lastSequence = 0;

    /**
     * Generate a new TSID string. Monotonic within one process: when the
     * clock does not advance (or goes back), the sequence counts on, and
     * a full sequence moves to the next millisecond.
     *
     * @return string 13-character Crockford Base32 encoded ID
     */
    public static function generate(): string
    {
        $now = (int) floor(microtime(true) * 1000);
        if ($now > self::$lastMs) {
            $ms = $now;
            $sequence = random_int(0, self::SEQUENCE_MASK);
        } elseif (self::$lastSequence < self::SEQUENCE_MASK) {
            $ms = self::$lastMs;
            $sequence = self::$lastSequence + 1;
        } else {
            $ms = self::$lastMs + 1;
            $sequence = random_int(0, self::SEQUENCE_MASK);
        }
        self::$lastMs = $ms;
        self::$lastSequence = $sequence;

        $value = ($ms << (self::SEQUENCE_BITS + self::RANDOM_BITS))
            | ($sequence << self::RANDOM_BITS)
            | random_int(0, (1 << self::RANDOM_BITS) - 1);

        return self::encode($value);
    }

    /**
     * Generate a BRANDED (typed) TSID: "{prefix}_{raw}" — matching the
     * FlowCatalyst platform convention (e.g. `aud_…`, `prn_…`). Use a short
     * lowercase prefix for your own entities (e.g. "cmt" → `cmt_6F7JC2A6JFR7N`).
     *
     * @throws \InvalidArgumentException when the prefix is empty or contains "_"
     */
    public static function generateWithPrefix(string $prefix): string
    {
        if ($prefix === '' || str_contains($prefix, '_')) {
            throw new \InvalidArgumentException('TSID prefix must be non-empty and contain no underscore.');
        }

        return $prefix . '_' . self::generate();
    }

    /**
     * Decode a Crockford Base32 string to a 64-bit value (case ignored).
     *
     * @throws \InvalidArgumentException when it is not a 13-character TSID
     */
    public static function decode(string $tsid): int
    {
        $text = strtoupper($tsid);
        if (! self::isValid($text) || $text[0] > '7') {
            throw new \InvalidArgumentException('not a TSID: ' . $tsid);
        }
        $value = 0;
        for ($i = 0; $i < 13; $i++) {
            $value = ($value << 5) | strpos(self::ALPHABET, $text[$i]);
        }

        return $value;
    }

    /**
     * Encode a non-negative 64-bit value to a 13-character, upper-case TSID string.
     *
     * @throws \InvalidArgumentException when the value is negative
     */
    public static function encode(int $value): string
    {
        if ($value < 0) {
            throw new \InvalidArgumentException('a TSID is not negative');
        }
        $text = '';
        for ($shift = 60; $shift >= 0; $shift -= 5) {
            $text .= self::ALPHABET[($value >> $shift) & 0x1F];
        }

        return $text;
    }

    /**
     * Validate a TSID string.
     */
    public static function isValid(string $tsid): bool
    {
        if (strlen($tsid) !== 13) {
            return false;
        }

        // Crockford Base32 alphabet (case-insensitive, excludes I, L, O, U)
        return (bool) preg_match('/^[0-9A-HJKMNP-TV-Z]{13}$/i', $tsid);
    }

    /**
     * Extract the timestamp from a TSID. An id made before the switch to the
     * Unix epoch counted from 2020-01-01 and decodes to a time before 2020;
     * that time is read from its own epoch, so both kinds give the real time.
     */
    public static function getTimestamp(string $tsid): \DateTimeImmutable
    {
        $ms = self::decode($tsid) >> (self::SEQUENCE_BITS + self::RANDOM_BITS);
        if ($ms < self::LEGACY_EPOCH_MS) {
            $ms += self::LEGACY_EPOCH_MS;
        }

        $at = \DateTimeImmutable::createFromFormat('U.u', sprintf('%d.%03d000', intdiv($ms, 1000), $ms % 1000));

        return $at->setTimezone(new \DateTimeZone('UTC'));
    }
}
