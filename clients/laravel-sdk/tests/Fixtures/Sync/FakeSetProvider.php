<?php

declare(strict_types=1);

namespace Logres\Tests\Fixtures\Sync;

use Logres\Sync\ConnectionDefinition;
use Logres\Sync\ProvidesSyncDefinitionSets;
use Logres\Sync\SyncDefinitionSet;

/**
 * Test-only provider for `flowcatalyst.definitions.set_providers` — yields a
 * single global set with one connection, so a test can assert the command
 * resolved this class from the container and synced what it produced.
 */
final class FakeSetProvider implements ProvidesSyncDefinitionSets
{
    public function syncDefinitionSets(): iterable
    {
        yield SyncDefinitionSet::forApplication('orders')
            ->withConnections([ConnectionDefinition::make('conn-1', 'Conn 1')]);
    }
}
