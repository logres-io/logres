<?php

declare(strict_types=1);

namespace Logres\Tests\Unit\Outbox;

use Logres\Outbox\Contracts\OutboxDriver;
use Logres\Outbox\DTOs\CreateEventDto;
use Logres\Outbox\OutboxManager;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * An event carries no deduplicationId unless the application sets one: the outbox processor
 * sends the row id as the event's id, so a batch sent again is the same event without one. An
 * explicit non-blank value is written as given; an empty or blank one means none. The EVENT rows
 * of the shared vector (the Go SDK's outbox.json, read in place; authoritative for the SDKs) carry
 * none.
 *
 * Payload bytes are compared after a decode: PHP's json_encode escapes "/" and non-ASCII by
 * default, which the platform reads as the same value.
 */
final class EventDeduplicationTest extends TestCase
{
    private const VECTOR = __DIR__ . '/../../../../../pkg/fcsdk/outbox/testdata/conformance/outbox.json';

    /** @return array<string, array{object}> */
    public static function cases(): array
    {
        if (!is_file(self::VECTOR)) {
            return [];
        }
        $out = [];
        foreach (json_decode((string) file_get_contents(self::VECTOR), false, 512, JSON_THROW_ON_ERROR)->cases as $case) {
            $out[$case->name] = [$case];
        }
        return $out;
    }

    private static function build(object $ev, object $ctx): CreateEventDto
    {
        $seg = explode(':', $ev->type);
        $data = [];
        foreach ((array) $ev->fields as $k => $v) {
            if ($v !== null) {
                $data[$k] = json_decode(json_encode($v), true);
            }
        }
        $dto = CreateEventDto::create($ev->type, $data)
            ->withSource($seg[0] . ':' . $seg[1])
            ->withSubject($seg[1] . '.' . $seg[2] . '.' . $ev->subjectId)
            ->withMessageGroup($ev->messageGroup ?? ($seg[1] . ':' . $seg[2] . ':' . $ev->subjectId));
        if (!empty($ctx->correlation)) {
            $dto = $dto->withCorrelationId($ctx->correlation);
        }
        if (!empty($ctx->causation)) {
            $dto = $dto->withCausationId($ctx->causation);
        }
        if (!empty($ctx->client)) {
            $dto = $dto->withClientCode($ctx->client);
        }
        $cd = [];
        if (!empty($ctx->principal)) {
            $cd[] = ['key' => 'principalId', 'value' => $ctx->principal];
        }
        if (!empty($ctx->execution)) {
            $cd[] = ['key' => 'executionId', 'value' => $ctx->execution];
        }
        return $cd === [] ? $dto : $dto->withContextData($cd);
    }

    /** The payload with both JSON layers (the member and its embedded `data` string) re-encoded alike. */
    private static function normalised(string $payload): string
    {
        $p = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        $p['data'] = json_encode(json_decode($p['data'], true, 512, JSON_THROW_ON_ERROR));
        return json_encode($p);
    }

    #[DataProvider('cases')]
    public function test_the_event_rows_are_the_vectors(object $case): void
    {
        $want = array_values(array_filter($case->rows, static fn($r) => $r->type === 'EVENT'));
        $this->assertCount(count($case->events), $want);
        foreach ($case->events as $i => $ev) {
            // The vector pins the row id as the event id; the row id does not become a dedup id.
            $got = self::build($ev, $case->context)->toPayload($ev->eventId);
            $this->assertArrayNotHasKey('deduplicationId', $got);
            $this->assertSame(self::normalised($want[$i]->payloadText), self::normalised(json_encode($got)));
            // Member order is the vector's.
            $this->assertSame(array_keys((array) $want[$i]->payload), array_keys($got));

            $blank = self::build($ev, $case->context)->withDeduplicationId('')->toPayload('another-row');
            $this->assertSame($got, $blank);
        }
    }

    public function test_no_deduplication_id_is_written_by_default(): void
    {
        $driver = new DedupRecordingDriver();
        $outbox = new OutboxManager($driver, 'cli_1');
        $event = CreateEventDto::create('shop:sales:order:placed', ['a' => 1]);
        $ids = [$outbox->createEvent($event)];
        array_push($ids, ...$outbox->createEvents([$event, $event]));

        $this->assertCount(3, $driver->rows);
        $this->assertCount(3, array_unique($ids), 'identical events are separate rows');
        foreach ($driver->rows as $i => $row) {
            $this->assertSame($ids[$i], $row['id']);
            $this->assertObjectNotHasProperty('deduplicationId', json_decode($row['payload']));
        }
    }

    public function test_an_explicit_deduplication_id_is_written_as_given_and_a_blank_one_means_none(): void
    {
        $driver = new DedupRecordingDriver();
        $outbox = new OutboxManager($driver, 'cli_1');
        $base = CreateEventDto::create('shop:sales:order:shipped', []);
        $outbox->createEvent($base->withDeduplicationId('order-shipped:o1'));
        $outbox->createEvent($base->withDeduplicationId(''));
        $outbox->createEvent($base->withDeduplicationId('  '));
        $this->assertSame('order-shipped:o1', json_decode($driver->rows[0]['payload'])->deduplicationId);
        $this->assertObjectNotHasProperty('deduplicationId', json_decode($driver->rows[1]['payload']));
        $this->assertObjectNotHasProperty('deduplicationId', json_decode($driver->rows[2]['payload']));
    }
}

final class DedupRecordingDriver implements OutboxDriver
{
    /** @var list<array<string, mixed>> */
    public array $rows = [];

    public function insert(array $message): void
    {
        $this->rows[] = $message;
    }

    public function insertBatch(array $messages): void
    {
        array_push($this->rows, ...$messages);
    }
}
