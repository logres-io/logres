<?php

declare(strict_types=1);

namespace Logres\Outbox\Drivers;

use Logres\Exceptions\OutboxException;
use Logres\Outbox\Contracts\OutboxDriver;

/**
 * MongoDB driver for outbox messages.
 *
 * Requires mongodb/laravel-mongodb package.
 */
class MongoDriver implements OutboxDriver
{
    public function __construct(
        private readonly ?string $connection,
        private readonly string $collection = 'outbox_messages'
    ) {}

    /**
     * {@inheritdoc}
     */
    public function insert(array $message): void
    {
        $this->ensureMongoDbAvailable();

        try {
            $this->getCollection()->insertOne(self::document($message));
        } catch (\Exception $e) {
            throw OutboxException::insertFailed($e->getMessage());
        }
    }

    /**
     * {@inheritdoc}
     */
    public function insertBatch(array $messages): void
    {
        if (empty($messages)) {
            return;
        }

        $this->ensureMongoDbAvailable();

        try {
            $prepared = array_map(
                self::document(...),
                array_values($messages)
            );

            $this->getCollection()->insertMany($prepared);
        } catch (\Exception $e) {
            throw OutboxException::insertFailed($e->getMessage());
        }
    }

    /**
     * The document the outbox poller reads: snake_case names, the times as UTC
     * ISO-8601 strings with milliseconds (the poller compares them as text), and
     * `id` beside `_id`, which keeps it unique.
     *
     * @param array<string, mixed> $message
     * @return array<string, mixed>
     */
    public static function document(array $message): array
    {
        $at = self::isoMilliseconds($message['created_at']);

        return [
            '_id' => $message['id'],
            'id' => $message['id'],
            'type' => $message['type'],
            'message_group' => $message['message_group'] ?? null,
            'payload' => $message['payload'],
            'status' => (int) $message['status'],
            'retry_count' => 0,
            'error_message' => null,
            'created_at' => $at,
            'updated_at' => $at,
            'client_id' => $message['client_id'],
            'payload_size' => $message['payload_size'],
            'headers' => $message['headers'] ?? null,
        ];
    }

    /** `2026-12-01T10:15:02.481Z` for a row timestamp; see {@see epochMilliseconds()}. */
    private static function isoMilliseconds(string $timestamp): string
    {
        $ms = self::epochMilliseconds($timestamp);

        return gmdate('Y-m-d\TH:i:s', intdiv($ms, 1000)) . sprintf('.%03dZ', $ms % 1000);
    }

    /**
     * Milliseconds since the epoch of a row timestamp. The outbox manager writes
     * UTC without an offset (`2026-12-01 10:15:02.481`), so a value without an
     * offset is read as UTC (not in PHP's default time zone, as `strtotime`
     * would) and keeps its milliseconds. A value with an offset honours it.
     */
    public static function epochMilliseconds(string $timestamp): int
    {
        $utc = new \DateTimeZone('UTC');
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s.v', $timestamp, $utc)
            ?: \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $timestamp, $utc)
            ?: new \DateTimeImmutable($timestamp, $utc);

        return (int) $parsed->format('Uv');
    }

    /**
     * Get the MongoDB collection.
     *
     * @return \MongoDB\Collection
     */
    private function getCollection()
    {
        $connection = $this->connection ?? config('database.default');

        return app('db')->connection($connection)->getCollection($this->collection);
    }

    /**
     * Ensure MongoDB extension and package are available.
     */
    private function ensureMongoDbAvailable(): void
    {
        if (!extension_loaded('mongodb')) {
            throw OutboxException::mongoDbNotInstalled();
        }

        if (!class_exists(\MongoDB\BSON\UTCDateTime::class)) {
            throw OutboxException::mongoDbNotInstalled();
        }
    }
}
