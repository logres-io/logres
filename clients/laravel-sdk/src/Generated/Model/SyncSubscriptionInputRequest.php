<?php

namespace Logres\Generated\Model;

class SyncSubscriptionInputRequest
{
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * Connection code — stable across environments, unlike connectionId. By default resolves a connection owned by THIS application; set sharedConnection to resolve it among the shared (application-less) connections instead. Within either namespace, a client-scoped sync (clientId set) prefers its own client's connection, falling back to a global one; a client-less sync only resolves a global connection.
     *
     * @var string|null
     */
    public ?string $connectionCode;
    /**
     * @var string|null
     */
    public ?string $connectionId;
    /**
     * @var bool|null
     */
    public ?bool $dataOnly;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $dispatchPoolCode;
    /**
     * @var list<SyncSubscriptionEventTypeRequest>|null
     */
    public ?array $eventTypes;
    /**
     * @var int|null
     */
    public ?int $maxRetries;
    /**
     * @var string|null
     */
    public ?string $mode;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * Resolve connectionCode among the shared (application-less) connections instead of this application's own. Requires connectionCode.
     *
     * @var bool|null
     */
    public ?bool $sharedConnection;
    /**
     * @var string|null
     */
    public ?string $target;
    /**
     * @var int|null
     */
    public ?int $timeoutSeconds;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getConnectionCode(): ?string
    {
        return $this->connectionCode ?? null;
    }
    /**
     * @param string|null $connectionCode
     */
    public function setConnectionCode(?string $connectionCode): self
    {
        $this->connectionCode = $connectionCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getConnectionId(): ?string
    {
        return $this->connectionId ?? null;
    }
    /**
     * @param string|null $connectionId
     */
    public function setConnectionId(?string $connectionId): self
    {
        $this->connectionId = $connectionId;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getDataOnly(): ?bool
    {
        return $this->dataOnly ?? null;
    }
    /**
     * @param bool|null $dataOnly
     */
    public function setDataOnly(?bool $dataOnly): self
    {
        $this->dataOnly = $dataOnly;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDispatchPoolCode(): ?string
    {
        return $this->dispatchPoolCode ?? null;
    }
    /**
     * @param string|null $dispatchPoolCode
     */
    public function setDispatchPoolCode(?string $dispatchPoolCode): self
    {
        $this->dispatchPoolCode = $dispatchPoolCode;

        return $this;
    }
    /**
     * @return list<SyncSubscriptionEventTypeRequest>|null
     */
    public function getEventTypes(): ?array
    {
        return $this->eventTypes ?? null;
    }
    /**
     * @param list<SyncSubscriptionEventTypeRequest>|null $eventTypes
     */
    public function setEventTypes(?array $eventTypes): self
    {
        $this->eventTypes = $eventTypes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getMaxRetries(): ?int
    {
        return $this->maxRetries ?? null;
    }
    /**
     * @param int|null $maxRetries
     */
    public function setMaxRetries(?int $maxRetries): self
    {
        $this->maxRetries = $maxRetries;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMode(): ?string
    {
        return $this->mode ?? null;
    }
    /**
     * @param string|null $mode
     */
    public function setMode(?string $mode): self
    {
        $this->mode = $mode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSharedConnection(): ?bool
    {
        return $this->sharedConnection ?? null;
    }
    /**
     * @param bool|null $sharedConnection
     */
    public function setSharedConnection(?bool $sharedConnection): self
    {
        $this->sharedConnection = $sharedConnection;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTarget(): ?string
    {
        return $this->target ?? null;
    }
    /**
     * @param string|null $target
     */
    public function setTarget(?string $target): self
    {
        $this->target = $target;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getTimeoutSeconds(): ?int
    {
        return $this->timeoutSeconds ?? null;
    }
    /**
     * @param int|null $timeoutSeconds
     */
    public function setTimeoutSeconds(?int $timeoutSeconds): self
    {
        $this->timeoutSeconds = $timeoutSeconds;

        return $this;
    }
}