<?php

declare(strict_types=1);

namespace Logres\Tests\Fixtures\Connections;

use Logres\Attributes\AsConnection;

#[AsConnection(code: 'acme-webhook', name: 'Acme Webhook', application: 'billing', client: 'acme')]
final class ScopedConnectionFixture
{
}
