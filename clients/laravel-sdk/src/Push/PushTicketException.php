<?php

declare(strict_types=1);

namespace Logres\Push;

use Logres\Exceptions\LogresException;

/**
 * A ticket (or ticket key) the SDK refuses to build: the gateway would grant
 * nothing for it.
 */
final class PushTicketException extends LogresException
{
}
