<?php

declare(strict_types=1);

namespace Logres\Facades;

use Logres\Outbox\Contracts\OutboxDriver;
use Logres\Outbox\Drivers\DatabaseDriver;
use Logres\Outbox\DTOs\CreateAuditLogDto;
use Logres\Outbox\DTOs\CreateDispatchJobDto;
use Logres\Outbox\DTOs\CreateEventDto;
use Logres\Outbox\DTOs\CreatePushDto;
use Logres\Outbox\OutboxManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static string createEvent(CreateEventDto $event, ?OutboxDriver $driver = null)
 * @method static string createDispatchJob(CreateDispatchJobDto $job, ?OutboxDriver $driver = null)
 * @method static string[] createEvents(array $events, ?OutboxDriver $driver = null)
 * @method static string[] createDispatchJobs(array $jobs, ?OutboxDriver $driver = null)
 * @method static string createAuditLog(CreateAuditLogDto $auditLog, ?OutboxDriver $driver = null)
 * @method static string[] createAuditLogs(array $auditLogs, ?OutboxDriver $driver = null)
 * @method static string createPush(CreatePushDto $push, ?OutboxDriver $driver = null)
 * @method static string[] createPushes(array $pushes, ?OutboxDriver $driver = null)
 * @method static DatabaseDriver driverForConnection(?string $connection, string $table = 'outbox_messages', ?bool $warnOutsideTransaction = null)
 * @method static OutboxDriver driver()
 *
 * @see OutboxManager
 */
class Outbox extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return OutboxManager::class;
    }
}
