<?php

namespace Logres\Generated\Model;

class SubscriptionResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $clientIdentifier;
    /**
     * @var bool|null
     */
    public ?bool $clientScoped;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $connectionId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $createdBy;
    /**
     * @var list<ConfigEntryDTO>|null
     */
    public ?array $customConfig;
    /**
     * @var bool|null
     */
    public ?bool $dataOnly;
    /**
     * @var int|null
     */
    public ?int $delaySeconds;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $dispatchPoolCode;
    /**
     * @var string|null
     */
    public ?string $dispatchPoolId;
    /**
     * @var string|null
     */
    public ?string $endpoint;
    /**
     * @var list<EventTypeBindingDTO>|null
     */
    public ?array $eventTypes;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var int|null
     */
    public ?int $maxAgeSeconds;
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
     * @var string|null
     */
    public ?string $queue;
    /**
     * @var int|null
     */
    public ?int $sequence;
    /**
     * @var string|null
     */
    public ?string $serviceAccountId;
    /**
     * @var string|null
     */
    public ?string $source;
    /**
     * ACTIVE; PAUSED (its jobs are made and held until resumed); DISABLED (its events make no jobs until enabled)
     *
     * @var string|null
     */
    public ?string $status;
    /**
     * @var int|null
     */
    public ?int $timeoutSeconds;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getDollarSchema(): ?string
    {
        return $this->dollarSchema ?? null;
    }
    /**
     * @param string|null $dollarSchema
     */
    public function setDollarSchema(?string $dollarSchema): self
    {
        $this->dollarSchema = $dollarSchema;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientIdentifier(): ?string
    {
        return $this->clientIdentifier ?? null;
    }
    /**
     * @param string|null $clientIdentifier
     */
    public function setClientIdentifier(?string $clientIdentifier): self
    {
        $this->clientIdentifier = $clientIdentifier;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getClientScoped(): ?bool
    {
        return $this->clientScoped ?? null;
    }
    /**
     * @param bool|null $clientScoped
     */
    public function setClientScoped(?bool $clientScoped): self
    {
        $this->clientScoped = $clientScoped;

        return $this;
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
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt ?? null;
    }
    /**
     * @param \DateTime|null $createdAt
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCreatedBy(): ?string
    {
        return $this->createdBy ?? null;
    }
    /**
     * @param string|null $createdBy
     */
    public function setCreatedBy(?string $createdBy): self
    {
        $this->createdBy = $createdBy;

        return $this;
    }
    /**
     * @return list<ConfigEntryDTO>|null
     */
    public function getCustomConfig(): ?array
    {
        return $this->customConfig ?? null;
    }
    /**
     * @param list<ConfigEntryDTO>|null $customConfig
     */
    public function setCustomConfig(?array $customConfig): self
    {
        $this->customConfig = $customConfig;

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
     * @return int|null
     */
    public function getDelaySeconds(): ?int
    {
        return $this->delaySeconds ?? null;
    }
    /**
     * @param int|null $delaySeconds
     */
    public function setDelaySeconds(?int $delaySeconds): self
    {
        $this->delaySeconds = $delaySeconds;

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
     * @return string|null
     */
    public function getDispatchPoolId(): ?string
    {
        return $this->dispatchPoolId ?? null;
    }
    /**
     * @param string|null $dispatchPoolId
     */
    public function setDispatchPoolId(?string $dispatchPoolId): self
    {
        $this->dispatchPoolId = $dispatchPoolId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEndpoint(): ?string
    {
        return $this->endpoint ?? null;
    }
    /**
     * @param string|null $endpoint
     */
    public function setEndpoint(?string $endpoint): self
    {
        $this->endpoint = $endpoint;

        return $this;
    }
    /**
     * @return list<EventTypeBindingDTO>|null
     */
    public function getEventTypes(): ?array
    {
        return $this->eventTypes ?? null;
    }
    /**
     * @param list<EventTypeBindingDTO>|null $eventTypes
     */
    public function setEventTypes(?array $eventTypes): self
    {
        $this->eventTypes = $eventTypes;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getMaxAgeSeconds(): ?int
    {
        return $this->maxAgeSeconds ?? null;
    }
    /**
     * @param int|null $maxAgeSeconds
     */
    public function setMaxAgeSeconds(?int $maxAgeSeconds): self
    {
        $this->maxAgeSeconds = $maxAgeSeconds;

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
     * @return string|null
     */
    public function getQueue(): ?string
    {
        return $this->queue ?? null;
    }
    /**
     * @param string|null $queue
     */
    public function setQueue(?string $queue): self
    {
        $this->queue = $queue;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSequence(): ?int
    {
        return $this->sequence ?? null;
    }
    /**
     * @param int|null $sequence
     */
    public function setSequence(?int $sequence): self
    {
        $this->sequence = $sequence;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getServiceAccountId(): ?string
    {
        return $this->serviceAccountId ?? null;
    }
    /**
     * @param string|null $serviceAccountId
     */
    public function setServiceAccountId(?string $serviceAccountId): self
    {
        $this->serviceAccountId = $serviceAccountId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source ?? null;
    }
    /**
     * @param string|null $source
     */
    public function setSource(?string $source): self
    {
        $this->source = $source;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }
    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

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
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt ?? null;
    }
    /**
     * @param \DateTime|null $updatedAt
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}