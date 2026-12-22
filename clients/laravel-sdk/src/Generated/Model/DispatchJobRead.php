<?php

namespace Logres\Generated\Model;

class DispatchJobRead
{
    /**
     * @var string|null
     */
    public ?string $aggregate;
    /**
     * @var string|null
     */
    public ?string $application;
    /**
     * Delivery attempts made, the final one included; deferrals (ack=false, 429) are not attempts
     *
     * @var int|null
     */
    public ?int $attemptCount;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $clientIdentifier;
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
     * @var string|null
     */
    public ?string $descriptor;
    /**
     * @var string|null
     */
    public ?string $dispatchMode;
    /**
     * @var string|null
     */
    public ?string $eventId;
    /**
     * @var string|null
     */
    public ?string $id;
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
     * @var int|null
     */
    public ?int $priority;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $scheduledFor;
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
    public ?string $subdomain;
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
    public function getAggregate(): ?string
    {
        return $this->aggregate ?? null;
    }
    /**
     * @param string|null $aggregate
     */
    public function setAggregate(?string $aggregate): self
    {
        $this->aggregate = $aggregate;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplication(): ?string
    {
        return $this->application ?? null;
    }
    /**
     * @param string|null $application
     */
    public function setApplication(?string $application): self
    {
        $this->application = $application;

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
    public function getDispatchMode(): ?string
    {
        return $this->dispatchMode ?? null;
    }
    /**
     * @param string|null $dispatchMode
     */
    public function setDispatchMode(?string $dispatchMode): self
    {
        $this->dispatchMode = $dispatchMode;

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
     * @return int|null
     */
    public function getPriority(): ?int
    {
        return $this->priority ?? null;
    }
    /**
     * @param int|null $priority
     */
    public function setPriority(?int $priority): self
    {
        $this->priority = $priority;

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
    public function getSubdomain(): ?string
    {
        return $this->subdomain ?? null;
    }
    /**
     * @param string|null $subdomain
     */
    public function setSubdomain(?string $subdomain): self
    {
        $this->subdomain = $subdomain;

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