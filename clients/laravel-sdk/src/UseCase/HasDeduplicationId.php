<?php

declare(strict_types=1);

namespace Logres\UseCase;

/**
 * Implemented by a domain event that opts in to value deduplication.
 *
 * The event id already makes a resend the same event, so most events do not
 * need this. Implement it only when the same business fact may be produced
 * twice under different ids (a webhook delivered twice, an import run again),
 * for example "order-shipped:{$orderId}": the platform drops a second event
 * with the same deduplication id for the same client and the same application
 * (the event type's first segment) stored in the last 24 hours by default (LOGRES_EVENT_DEDUPLICATION_WINDOW).
 *
 * {@see OutboxUnitOfWork} writes the value as the event's deduplicationId. An
 * empty or blank string means none.
 *
 * @example
 * ```php
 * final class OrderShipped extends BaseDomainEvent implements HasDeduplicationId
 * {
 *     public function deduplicationId(): string
 *     {
 *         return "order-shipped:{$this->data['orderId']}";
 *     }
 * }
 * ```
 */
interface HasDeduplicationId
{
    public function deduplicationId(): string;
}
