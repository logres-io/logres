<?php

declare(strict_types=1);

namespace Logres\Facades;

use Logres\Client\Admin;
use Logres\Client\LogresClient;
use Logres\Client\Resources\Applications;
use Logres\Client\Resources\DispatchPools;
use Logres\Client\Resources\EventTypes;
use Logres\Client\Resources\SearchableKeys;
use Logres\Client\Resources\IngestionSets;
use Logres\Client\Resources\Ingestions;
use Logres\Client\Resources\Permissions;
use Logres\Client\Resources\Roles;
use Logres\Client\Resources\Subscriptions;
use Illuminate\Support\Facades\Facade;

/**
 * @method static Admin admin()
 * @method static EventTypes eventTypes()
 * @method static SearchableKeys searchableKeys()
 * @method static Ingestions ingestions()
 * @method static IngestionSets ingestionSets()
 * @method static Subscriptions subscriptions()
 * @method static DispatchPools dispatchPools()
 * @method static \Logres\Client\Resources\DispatchJobs dispatchJobs()
 * @method static Roles roles()
 * @method static Permissions permissions()
 * @method static Applications applications()
 * @method static \Logres\Client\Resources\FieldWorkers fieldWorkers()
 * @method static \Logres\Client\Resources\FieldDevices fieldDevices()
 * @method static \Logres\Client\Resources\FieldPolicies fieldPolicies()
 * @method static \Logres\Client\Resources\FieldTokens fieldTokens()
 * @method static \Logres\Generated\Model\FieldTokenIntrospectResponse|null introspectFieldToken(string $token)
 * @method static array request(string $method, string $endpoint, array $options = [], bool $repeatable = false)
 *
 * @see LogresClient
 */
class Logres extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return LogresClient::class;
    }
}
