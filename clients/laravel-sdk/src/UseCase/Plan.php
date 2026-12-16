<?php

declare(strict_types=1);

namespace FlowCatalyst\UseCase;

use FlowCatalyst\Exceptions\PushException;
use FlowCatalyst\Outbox\DTOs\CreatePushDto;

/**
 * Plan — a pending change + the domain event it produces, built by an
 * {@link Operation}'s `execute` phase but NOT yet committed. {@link Runner} is
 * the only thing that applies a Plan, and it does so inside one transaction
 * (aggregate write + event + optional audit, atomically).
 *
 * Plan is sealed: its constructor is private, so the only ways to build one are
 * {@link Plan::save()} / {@link Plan::delete()} / {@link Plan::emit()}. An
 * operation therefore cannot reach the database except by returning a Plan and
 * letting the Runner apply it. (PHP has no module-private visibility, so the
 * seal is convention-level — but the structure carries the invariant: `execute`
 * returns a Plan and only the Runner applies it.) The PHP analogue of the Go
 * SDK's sealed `Plan[E]`.
 *
 * @template TEvent of DomainEvent
 */
final class Plan
{
    private const KIND_SAVE = 'save';
    private const KIND_DELETE = 'delete';
    private const KIND_EMIT = 'emit';

    private function __construct(
        /** @var non-empty-list<array{kind: string, event: DomainEvent, aggregate: ?Aggregate, repo: ?Repo}> */
        private readonly array $steps,
        /** @var list<array{event: DomainEvent, push: CreatePushDto|callable(DomainEvent):CreatePushDto}> */
        private readonly array $pushes = [],
    ) {}

    /**
     * Plan an aggregate upsert with its domain event (create / update).
     *
     * @template T of DomainEvent
     * @param T $event
     * @return self<T>
     */
    public static function save(Aggregate $aggregate, Repo $repo, DomainEvent $event): self
    {
        return new self([
            ['kind' => self::KIND_SAVE, 'event' => $event, 'aggregate' => $aggregate, 'repo' => $repo],
        ]);
    }

    /**
     * Plan an aggregate deletion with its domain event.
     *
     * @template T of DomainEvent
     * @param T $event
     * @return self<T>
     */
    public static function delete(Aggregate $aggregate, Repo $repo, DomainEvent $event): self
    {
        return new self([
            ['kind' => self::KIND_DELETE, 'event' => $event, 'aggregate' => $aggregate, 'repo' => $repo],
        ]);
    }

    /**
     * Plan a domain event with no aggregate change (e.g. UserLoggedIn).
     *
     * @template T of DomainEvent
     * @param T $event
     * @return self<T>
     */
    public static function emit(DomainEvent $event): self
    {
        return new self([
            ['kind' => self::KIND_EMIT, 'event' => $event, 'aggregate' => null, 'repo' => null],
        ]);
    }

    /**
     * Return the primary result event of this plan (before commit).
     *
     * @return TEvent
     */
    public function event(): DomainEvent
    {
        /** @var TEvent $event */
        $event = $this->steps[0]['event'];
        return $event;
    }

    /**
     * Append another aggregate save + domain event to this plan (immutable).
     *
     * @return self<TEvent>
     */
    public function andSave(Aggregate $aggregate, Repo $repo, DomainEvent $event): self
    {
        return new self(
            [...$this->steps, ['kind' => self::KIND_SAVE, 'event' => $event, 'aggregate' => $aggregate, 'repo' => $repo]],
            $this->pushes,
        );
    }

    /**
     * Append another aggregate delete + domain event to this plan (immutable).
     *
     * @return self<TEvent>
     */
    public function andDelete(Aggregate $aggregate, Repo $repo, DomainEvent $event): self
    {
        return new self(
            [...$this->steps, ['kind' => self::KIND_DELETE, 'event' => $event, 'aggregate' => $aggregate, 'repo' => $repo]],
            $this->pushes,
        );
    }

    /**
     * Append another domain event to this plan (immutable).
     *
     * @return self<TEvent>
     */
    public function andEmit(DomainEvent $event): self
    {
        return new self(
            [...$this->steps, ['kind' => self::KIND_EMIT, 'event' => $event, 'aggregate' => null, 'repo' => null]],
            $this->pushes,
        );
    }

    /**
     * Merge one or more other plans into this plan in order, so all aggregate
     * writes, domain events, and pushes commit atomically in one transaction
     * returning this plan's primary event. Neither this plan nor any other plan
     * is mutated.
     *
     * @param Plan<DomainEvent>|null ...$others
     * @return self<TEvent>
     */
    public function merge(?self ...$others): self
    {
        $steps = $this->steps;
        $pushes = $this->pushes;
        foreach ($others as $other) {
            if ($other === null) {
                continue;
            }
            $steps = [...$steps, ...$other->steps];
            $pushes = [...$pushes, ...$other->pushes];
        }
        return new self($steps, $pushes);
    }

    /**
     * Add pushes to a plan: PUSH outbox rows written in the plan's transaction,
     * after the aggregate and the event, so the clients are told of the change
     * only if it commits. Each push is a {@see CreatePushDto}, or a callable of
     * the committed event returning one.
     *
     *     return Plan::save($order, $repo, $event)->andPush(
     *         CreatePushDto::create("shop:orders:{$order->id()}", 'order.updated', ['status' => 'placed']),
     *         fn (OrderPlaced $e) => CreatePushDto::create('shop:board', 'refresh', ['eventId' => $e->eventId()])->withUngrouped(),
     *     );
     *
     * An invalid push fails the plan (a validation error carrying the push's
     * code) and the transaction rolls back: nothing is written. The unit of
     * work must implement {@see PushesUnitOfWork} ({@see OutboxUnitOfWork} does).
     *
     * @param CreatePushDto|callable(DomainEvent):CreatePushDto ...$pushes
     * @return self<TEvent>
     */
    public function andPush(CreatePushDto|callable ...$pushes): self
    {
        $primaryEvent = $this->steps[0]['event'];
        $bound = array_map(
            static fn (CreatePushDto|callable $p): array => ['event' => $primaryEvent, 'push' => $p],
            array_values($pushes),
        );
        return new self($this->steps, [...$this->pushes, ...$bound]);
    }

    /**
     * Apply the plan against the unit of work. Only {@link Runner} calls this,
     * inside the transaction it owns — all steps run in order so every
     * aggregate write, event, audit row, and push lands in the same transaction.
     *
     * @return Result<TEvent>
     *
     * @internal
     */
    public function apply(UnitOfWork $uow, mixed $command): Result
    {
        /** @var Result<TEvent>|null $primary */
        $primary = null;
        foreach ($this->steps as $i => $step) {
            $committed = $this->commitStep($uow, $step, $command);
            if ($committed->isFailure()) {
                /** @var Result<TEvent> $committed */
                return $committed;
            }
            if ($i === 0) {
                /** @var Result<TEvent> $committed */
                $primary = $committed;
            }
        }
        if ($primary === null) {
            return Result::failure(UseCaseError::infrastructure('EMPTY_PLAN', 'plan has no steps'));
        }
        if ($this->pushes === []) {
            return $primary;
        }

        // The push rows join the transaction the events were written in. A failure
        // here fails the plan; the Runner then rolls the whole transaction back.
        if (!$uow instanceof PushesUnitOfWork) {
            return Result::failure(UseCaseError::infrastructure(
                'PUSH_UNSUPPORTED',
                'this unit of work cannot write pushes (it does not implement PushesUnitOfWork)',
            ));
        }
        try {
            foreach ($this->pushes as $entry) {
                $push = $entry['push'];
                $uow->emitPush($push instanceof CreatePushDto ? $push : $push($entry['event']));
            }
        } catch (PushException $e) {
            return Result::failure(UseCaseError::validation($e->errorCode(), $e->getMessage()));
        } catch (\Throwable $e) {
            return Result::failure(UseCaseError::infrastructure('PUSH_FAILED', $e->getMessage(), ['cause' => $e::class]));
        }

        return $primary;
    }

    /**
     * @param array{kind: string, event: DomainEvent, aggregate: ?Aggregate, repo: ?Repo} $step
     * @return Result<DomainEvent>
     */
    private function commitStep(UnitOfWork $uow, array $step, mixed $command): Result
    {
        switch ($step['kind']) {
            case self::KIND_SAVE:
                /** @var Aggregate $agg */
                $agg = $step['aggregate'];
                /** @var Repo $repo */
                $repo = $step['repo'];
                $repo->persist($agg);
                return $uow->commit($step['event'], $command);
            case self::KIND_DELETE:
                /** @var Aggregate $agg */
                $agg = $step['aggregate'];
                /** @var Repo $repo */
                $repo = $step['repo'];
                $repo->delete($agg);
                return $uow->commit($step['event'], $command);
            default: // KIND_EMIT
                return $uow->emitEvent($step['event'], $command);
        }
    }
}
