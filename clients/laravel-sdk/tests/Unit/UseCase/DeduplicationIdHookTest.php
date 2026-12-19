<?php

declare(strict_types=1);

namespace Logres\Tests\Unit\UseCase;

use Logres\Outbox\Contracts\OutboxDriver;
use Logres\Outbox\OutboxManager;
use Logres\UseCase\BaseDomainEvent;
use Logres\UseCase\DomainEvent;
use Logres\UseCase\DomainEventHelpers;
use Logres\UseCase\ExecutionContext;
use Logres\UseCase\HasDeduplicationId;
use Logres\UseCase\OutboxUnitOfWork;
use PHPUnit\Framework\TestCase;

/**
 * A domain event that implements HasDeduplicationId has its non-blank value written as the event's
 * deduplicationId; an empty or blank value, or an event without the interface, writes none.
 */
final class DeduplicationIdHookTest extends TestCase
{
    public function test_a_value_is_written_as_given(): void
    {
        self::assertSame('order-shipped:o1', self::written(new DedupOrderShipped('o1', 'order-shipped:o1')));
    }

    public function test_an_empty_value_means_none(): void
    {
        self::assertNull(self::written(new DedupOrderShipped('o2', '')));
    }

    public function test_a_blank_value_means_none(): void
    {
        self::assertNull(self::written(new DedupOrderShipped('o3', '   ')));
    }

    public function test_an_event_without_the_interface_writes_none(): void
    {
        self::assertNull(self::written(new PlainOrderShipped('o4')));
    }

    private static function written(DomainEvent $event): ?string
    {
        $driver = new HookRecordingDriver();
        $uow = new OutboxUnitOfWork(new OutboxManager($driver, 'cli_1'));

        $result = $uow->emitEvent($event, []);

        self::assertTrue($result->isSuccess());
        self::assertCount(1, $driver->rows);
        return json_decode($driver->rows[0]['payload'], true)['deduplicationId'] ?? null;
    }
}

/** @extends BaseDomainEvent<array{orderId: string}> */
class PlainOrderShipped extends BaseDomainEvent
{
    public function __construct(string $orderId)
    {
        parent::__construct(
            [
                'eventType' => 'shop:orders:order:shipped',
                'specVersion' => '1.0',
                'source' => 'shop:orders',
                'subject' => DomainEventHelpers::subject('orders', 'order', $orderId),
                'messageGroup' => DomainEventHelpers::messageGroup('orders', 'order', $orderId),
            ],
            ExecutionContext::create('prn_test'),
            ['orderId' => $orderId],
        );
    }
}

final class DedupOrderShipped extends PlainOrderShipped implements HasDeduplicationId
{
    public function __construct(string $orderId, private readonly string $dedup)
    {
        parent::__construct($orderId);
    }

    public function deduplicationId(): string
    {
        return $this->dedup;
    }
}

final class HookRecordingDriver implements OutboxDriver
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
