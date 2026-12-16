<?php

declare(strict_types=1);

namespace Logres\Tests\Fixtures\Connections;

use Logres\Attributes\AsConnection;

#[AsConnection(code: 'orders-webhook', name: 'Orders Webhook')]
final class GlobalConnectionFixture
{
}
