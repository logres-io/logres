<?php

declare(strict_types=1);

namespace Logres\Tests\Unit\Support;

use Logres\Support\TsidGenerator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class TsidGeneratorTest extends TestCase
{
    public function test_generate_is_raw_13_char_tsid(): void
    {
        $id = TsidGenerator::generate();
        $this->assertSame(13, strlen($id));
        $this->assertTrue(TsidGenerator::isValid($id));
    }

    public function test_generate_counts_from_the_unix_epoch(): void
    {
        $before = (int) floor(microtime(true) * 1000);
        $id = TsidGenerator::generate();
        $after = (int) floor(microtime(true) * 1000);

        // The top 42 bits are the milliseconds since 1970, as the platform reads them.
        $ms = TsidGenerator::decode($id) >> 22;
        $this->assertGreaterThanOrEqual($before, $ms);
        $this->assertLessThanOrEqual($after + 1, $ms);
        $this->assertSame($id, strtoupper($id));
        $this->assertMatchesRegularExpression('/^[0-7]/', $id);
    }

    public function test_ids_are_monotonic_within_a_process(): void
    {
        $previous = TsidGenerator::generate();
        for ($i = 0; $i < 10000; $i++) {
            $next = TsidGenerator::generate();
            $this->assertGreaterThan($previous, $next);
            $previous = $next;
        }
    }

    public function test_an_id_from_before_the_switch_keeps_its_time_and_sorts_first(): void
    {
        // An id odan/tsid made at 2026-01-01T00:00:00Z, counting from 2020-01-01.
        $at = 1767225600000;
        $legacy = TsidGenerator::encode(($at - 1577836800000) << 22);

        $this->assertSame('2026-01-01T00:00:00.000+00:00', TsidGenerator::getTimestamp($legacy)->format('Y-m-d\TH:i:s.vP'));
        $this->assertLessThan(TsidGenerator::generate(), $legacy);
    }

    public function test_get_timestamp_reads_a_new_id(): void
    {
        $id = TsidGenerator::generate();
        $ms = TsidGenerator::decode($id) >> 22;

        $this->assertSame($ms, (int) TsidGenerator::getTimestamp($id)->format('Uv'));
    }

    public function test_branded_tsid_is_prefix_underscore_raw(): void
    {
        $id = TsidGenerator::generateWithPrefix('cmt');
        $this->assertMatchesRegularExpression('/^cmt_[0-9A-HJKMNP-TV-Z]{13}$/i', $id);

        // The body after the prefix is a valid raw TSID.
        $this->assertTrue(TsidGenerator::isValid(substr($id, 4)));
    }

    public function test_empty_prefix_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        TsidGenerator::generateWithPrefix('');
    }

    public function test_underscore_in_prefix_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        TsidGenerator::generateWithPrefix('cm_t');
    }
}
