<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateSubscriptionRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * Subscribes to client-scoped event types. Omitted means false.
     *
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
    public ?string $dispatchPoolId;
    /**
     * http(s) URL delivery target
     *
     * @var string|null
     */
    public ?string $endpoint;
    /**
     * @var list<EventTypeBindingDTO>|null
     */
    public ?array $eventTypes;
    /**
     * @var int|null
     */
    public ?int $maxAgeSeconds;
    /**
     * @var int|null
     */
    public ?int $maxRetries;
    /**
     * Dispatch mode. Omitted means NEXT_ON_ERROR: a message group is delivered in sequence, one at a time, moving on past a failure. BLOCK_ON_ERROR stops the group at a failure instead; IMMEDIATE opts out of ordering entirely. Ordering applies only to messages that carry a message group.
     *
     * @var string|null
     */
    public ?string $mode;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * Dispatch priority: DEFAULT or HIGH_PRIORITY (matched ignoring case). Selects which of the client's two dispatch queues jobs raised from this subscription publish to. Omitted or blank leaves it unset, which publishes as DEFAULT.
     *
     * @var string|null
     */
    public ?string $queue;
    /**
     * Orders this subscription's dispatch jobs within a message group, lower first. Omitted means 99. Not negative.
     *
     * @var int|null
     */
    public ?int $sequence;
    /**
     * @var string|null
     */
    public ?string $serviceAccountId;
    /**
     * @var int|null
     */
    public ?int $timeoutSeconds;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientId' => 'clientId', 'clientScoped' => 'clientScoped', 'code' => 'code', 'connectionId' => 'connectionId', 'customConfig' => 'customConfig', 'dataOnly' => 'dataOnly', 'delaySeconds' => 'delaySeconds', 'description' => 'description', 'dispatchPoolId' => 'dispatchPoolId', 'endpoint' => 'endpoint', 'eventTypes' => 'eventTypes', 'maxAgeSeconds' => 'maxAgeSeconds', 'maxRetries' => 'maxRetries', 'mode' => 'mode', 'name' => 'name', 'queue' => 'queue', 'sequence' => 'sequence', 'serviceAccountId' => 'serviceAccountId', 'timeoutSeconds' => 'timeoutSeconds'];
    }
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