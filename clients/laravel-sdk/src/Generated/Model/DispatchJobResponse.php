<?php

namespace Logres\Generated\Model;

class DispatchJobResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Delivery attempts made, the final one included; deferrals (ack=false, 429) are not attempts
     *
     * @var int|null
     */
    public ?int $attemptCount;
    /**
     * @var list<AttemptDTO>|null
     */
    public ?array $attempts;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $completedAt;
    /**
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var bool|null
     */
    public ?bool $dataOnly;
    /**
     * @var string|null
     */
    public ?string $descriptor;
    /**
     * @var string|null
     */
    public ?string $dispatchPoolId;
    /**
     * @var int|null
     */
    public ?int $durationMillis;
    /**
     * @var string|null
     */
    public ?string $eventId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $expiresAt;
    /**
     * @var string|null
     */
    public ?string $externalId;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $idempotencyKey;
    /**
     * @var string|null
     */
    public ?string $kind;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastAttemptAt;
    /**
     * @var string|null
     */
    public ?string $lastError;
    /**
     * @var int|null
     */
    public ?int $maxRetries;
    /**
     * @var string|null
     */
    public ?string $messageGroup;
    /**
     * @var list<MetadataDTO>|null
     */
    public ?array $metadata;
    /**
     * @var string|null
     */
    public ?string $mode;
    /**
     * @var string|null
     */
    public ?string $payload;
    /**
     * @var string|null
     */
    public ?string $payloadContentType;
    /**
     * True when the job's payload could not be read from the payload store for this response (the store failed, or the payload is missing); payload is then absent. Absent otherwise.
     *
     * @var bool|null
     */
    public ?bool $payloadUnavailable;
    /**
     * @var string|null
     */
    public ?string $protocol;
    /**
     * @var string|null
     */
    public ?string $retryStrategy;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $scheduledFor;
    /**
     * @var string|null
     */
    public ?string $schemaId;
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
     * @var string|null
     */
    public ?string $status;
    /**
     * @var string|null
     */
    public ?string $subject;
    /**
     * @var string|null
     */
    public ?string $subscriptionId;
    /**
     * @var string|null
     */
    public ?string $targetUrl;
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
     * @return int|null
     */
    public function getAttemptCount(): ?int
    {
        return $this->attemptCount ?? null;
    }
    /**
     * @param int|null $attemptCount
     */
    public function setAttemptCount(?int $attemptCount): self
    {
        $this->attemptCount = $attemptCount;

        return $this;
    }
    /**
     * @return list<AttemptDTO>|null
     */
    public function getAttempts(): ?array
    {
        return $this->attempts ?? null;
    }
    /**
     * @param list<AttemptDTO>|null $attempts
     */
    public function setAttempts(?array $attempts): self
    {
        $this->attempts = $attempts;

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
     * @return \DateTime|null
     */
    public function getCompletedAt(): ?\DateTime
    {
        return $this->completedAt ?? null;
    }
    /**
     * @param \DateTime|null $completedAt
     */
    public function setCompletedAt(?\DateTime $completedAt): self
    {
        $this->completedAt = $completedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCorrelationId(): ?string
    {
        return $this->correlationId ?? null;
    }
    /**
     * @param string|null $correlationId
     */
    public function setCorrelationId(?string $correlationId): self
    {
        $this->correlationId = $correlationId;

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
    public function getDescriptor(): ?string
    {
        return $this->descriptor ?? null;
    }
    /**
     * @param string|null $descriptor
     */
    public function setDescriptor(?string $descriptor): self
    {
        $this->descriptor = $descriptor;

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
     * @return int|null
     */
    public function getDurationMillis(): ?int
    {
        return $this->durationMillis ?? null;
    }
    /**
     * @param int|null $durationMillis
     */
    public function setDurationMillis(?int $durationMillis): self
    {
        $this->durationMillis = $durationMillis;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEventId(): ?string
    {
        return $this->eventId ?? null;
    }
    /**
     * @param string|null $eventId
     */
    public function setEventId(?string $eventId): self
    {
        $this->eventId = $eventId;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt ?? null;
    }
    /**
     * @param \DateTime|null $expiresAt
     */
    public function setExpiresAt(?\DateTime $expiresAt): self
    {
        $this->expiresAt = $expiresAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getExternalId(): ?string
    {
        return $this->externalId ?? null;
    }
    /**
     * @param string|null $externalId
     */
    public function setExternalId(?string $externalId): self
    {
        $this->externalId = $externalId;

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
     * @return string|null
     */
    public function getIdempotencyKey(): ?string
    {
        return $this->idempotencyKey ?? null;
    }
    /**
     * @param string|null $idempotencyKey
     */
    public function setIdempotencyKey(?string $idempotencyKey): self
    {
        $this->idempotencyKey = $idempotencyKey;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getKind(): ?string
    {
        return $this->kind ?? null;
    }
    /**
     * @param string|null $kind
     */
    public function setKind(?string $kind): self
    {
        $this->kind = $kind;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getLastAttemptAt(): ?\DateTime
    {
        return $this->lastAttemptAt ?? null;
    }
    /**
     * @param \DateTime|null $lastAttemptAt
     */
    public function setLastAttemptAt(?\DateTime $lastAttemptAt): self
    {
        $this->lastAttemptAt = $lastAttemptAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLastError(): ?string
    {
        return $this->lastError ?? null;
    }
    /**
     * @param string|null $lastError
     */
    public function setLastError(?string $lastError): self
    {
        $this->lastError = $lastError;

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
    public function getMessageGroup(): ?string
    {
        return $this->messageGroup ?? null;
    }
    /**
     * @param string|null $messageGroup
     */
    public function setMessageGroup(?string $messageGroup): self
    {
        $this->messageGroup = $messageGroup;

        return $this;
    }
    /**
     * @return list<MetadataDTO>|null
     */
    public function getMetadata(): ?array
    {
        return $this->metadata ?? null;
    }
    /**
     * @param list<MetadataDTO>|null $metadata
     */
    public function setMetadata(?array $metadata): self
    {
        $this->metadata = $metadata;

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
    public function getPayload(): ?string
    {
        return $this->payload ?? null;
    }
    /**
     * @param string|null $payload
     */
    public function setPayload(?string $payload): self
    {
        $this->payload = $payload;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPayloadContentType(): ?string
    {
        return $this->payloadContentType ?? null;
    }
    /**
     * @param string|null $payloadContentType
     */
    public function setPayloadContentType(?string $payloadContentType): self
    {
        $this->payloadContentType = $payloadContentType;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getPayloadUnavailable(): ?bool
    {
        return $this->payloadUnavailable ?? null;
    }
    /**
     * @param bool|null $payloadUnavailable
     */
    public function setPayloadUnavailable(?bool $payloadUnavailable): self
    {
        $this->payloadUnavailable = $payloadUnavailable;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getProtocol(): ?string
    {
        return $this->protocol ?? null;
    }
    /**
     * @param string|null $protocol
     */
    public function setProtocol(?string $protocol): self
    {
        $this->protocol = $protocol;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRetryStrategy(): ?string
    {
        return $this->retryStrategy ?? null;
    }
    /**
     * @param string|null $retryStrategy
     */
    public function setRetryStrategy(?string $retryStrategy): self
    {
        $this->retryStrategy = $retryStrategy;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getScheduledFor(): ?\DateTime
    {
        return $this->scheduledFor ?? null;
    }
    /**
     * @param \DateTime|null $scheduledFor
     */
    public function setScheduledFor(?\DateTime $scheduledFor): self
    {
        $this->scheduledFor = $scheduledFor;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSchemaId(): ?string
    {
        return $this->schemaId ?? null;
    }
    /**
     * @param string|null $schemaId
     */
    public function setSchemaId(?string $schemaId): self
    {
        $this->schemaId = $schemaId;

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
     * @return string|null
     */
    public function getSubject(): ?string
    {
        return $this->subject ?? null;
    }
    /**
     * @param string|null $subject
     */
    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubscriptionId(): ?string
    {
        return $this->subscriptionId ?? null;
    }
    /**
     * @param string|null $subscriptionId
     */
    public function setSubscriptionId(?string $subscriptionId): self
    {
        $this->subscriptionId = $subscriptionId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTargetUrl(): ?string
    {
        return $this->targetUrl ?? null;
    }
    /**
     * @param string|null $targetUrl
     */
    public function setTargetUrl(?string $targetUrl): self
    {
        $this->targetUrl = $targetUrl;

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