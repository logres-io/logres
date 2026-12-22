<?php

namespace Logres\Generated\Model;

class ScheduledJobResponse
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
    public ?string $applicationId;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * Passed to the receiver in the firing envelope but NOT enforced by the platform: the platform fires every tick on schedule regardless of earlier runs, and the receiving service is responsible for enforcing concurrency (false = it should skip or serialise an overlapping run).
     *
     * @var bool|null
     */
    public ?bool $concurrent;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $createdBy;
    /**
     * 6-field, seconds-first cron expressions (sec min hour day-of-month month day-of-week); 5- and 7-field forms are rejected. A schedule faster than every 30 seconds is honoured.
     *
     * @var list<string>|null
     */
    public ?array $crons;
    /**
     * @var int|null
     */
    public ?int $deliveryMaxAttempts;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var bool|null
     */
    public ?bool $hasActiveInstance;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastFiredAt;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var mixed|null
     */
    public $payload;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var string|null
     */
    public ?string $targetUrl;
    /**
     * Passed to the receiver in the firing envelope and used as the HTTP timeout of the platform call (default 10s, bounded at 300s). Run-time limits beyond the call are the receiver's to enforce.
     *
     * @var int|null
     */
    public ?int $timeoutSeconds;
    /**
     * @var string|null
     */
    public ?string $timezone;
    /**
     * @var bool|null
     */
    public ?bool $tracksCompletion;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var string|null
     */
    public ?string $updatedBy;
    /**
     * @var int|null
     */
    public ?int $version;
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
    public function getApplicationId(): ?string
    {
        return $this->applicationId ?? null;
    }
    /**
     * @param string|null $applicationId
     */
    public function setApplicationId(?string $applicationId): self
    {
        $this->applicationId = $applicationId;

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
     * @return bool|null
     */
    public function getConcurrent(): ?bool
    {
        return $this->concurrent ?? null;
    }
    /**
     * @param bool|null $concurrent
     */
    public function setConcurrent(?bool $concurrent): self
    {
        $this->concurrent = $concurrent;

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
     * @return list<string>|null
     */
    public function getCrons(): ?array
    {
        return $this->crons ?? null;
    }
    /**
     * @param list<string>|null $crons
     */
    public function setCrons(?array $crons): self
    {
        $this->crons = $crons;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getDeliveryMaxAttempts(): ?int
    {
        return $this->deliveryMaxAttempts ?? null;
    }
    /**
     * @param int|null $deliveryMaxAttempts
     */
    public function setDeliveryMaxAttempts(?int $deliveryMaxAttempts): self
    {
        $this->deliveryMaxAttempts = $deliveryMaxAttempts;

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
     * @return bool|null
     */
    public function getHasActiveInstance(): ?bool
    {
        return $this->hasActiveInstance ?? null;
    }
    /**
     * @param bool|null $hasActiveInstance
     */
    public function setHasActiveInstance(?bool $hasActiveInstance): self
    {
        $this->hasActiveInstance = $hasActiveInstance;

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
     * @return \DateTime|null
     */
    public function getLastFiredAt(): ?\DateTime
    {
        return $this->lastFiredAt ?? null;
    }
    /**
     * @param \DateTime|null $lastFiredAt
     */
    public function setLastFiredAt(?\DateTime $lastFiredAt): self
    {
        $this->lastFiredAt = $lastFiredAt;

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
     * @return mixed|null
     */
    public function getPayload()
    {
        return $this->payload ?? null;
    }
    /**
     * @param mixed|null $payload
     */
    public function setPayload($payload): self
    {
        $this->payload = $payload;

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
     * @return string|null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone ?? null;
    }
    /**
     * @param string|null $timezone
     */
    public function setTimezone(?string $timezone): self
    {
        $this->timezone = $timezone;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getTracksCompletion(): ?bool
    {
        return $this->tracksCompletion ?? null;
    }
    /**
     * @param bool|null $tracksCompletion
     */
    public function setTracksCompletion(?bool $tracksCompletion): self
    {
        $this->tracksCompletion = $tracksCompletion;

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
    /**
     * @return string|null
     */
    public function getUpdatedBy(): ?string
    {
        return $this->updatedBy ?? null;
    }
    /**
     * @param string|null $updatedBy
     */
    public function setUpdatedBy(?string $updatedBy): self
    {
        $this->updatedBy = $updatedBy;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version ?? null;
    }
    /**
     * @param int|null $version
     */
    public function setVersion(?int $version): self
    {
        $this->version = $version;

        return $this;
    }
}