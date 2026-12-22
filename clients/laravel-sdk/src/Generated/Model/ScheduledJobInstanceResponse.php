<?php

namespace Logres\Generated\Model;

class ScheduledJobInstanceResponse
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
    public ?string $clientId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $completedAt;
    /**
     * @var mixed|null
     */
    public $completionResult;
    /**
     * @var string|null
     */
    public ?string $completionStatus;
    /**
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $deliveredAt;
    /**
     * @var int|null
     */
    public ?int $deliveryAttempts;
    /**
     * @var string|null
     */
    public ?string $deliveryError;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $firedAt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $jobCode;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $scheduledFor;
    /**
     * @var string|null
     */
    public ?string $scheduledJobId;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var string|null
     */
    public ?string $triggerKind;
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
     * @return mixed|null
     */
    public function getCompletionResult()
    {
        return $this->completionResult ?? null;
    }
    /**
     * @param mixed|null $completionResult
     */
    public function setCompletionResult($completionResult): self
    {
        $this->completionResult = $completionResult;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCompletionStatus(): ?string
    {
        return $this->completionStatus ?? null;
    }
    /**
     * @param string|null $completionStatus
     */
    public function setCompletionStatus(?string $completionStatus): self
    {
        $this->completionStatus = $completionStatus;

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
     * @return \DateTime|null
     */
    public function getDeliveredAt(): ?\DateTime
    {
        return $this->deliveredAt ?? null;
    }
    /**
     * @param \DateTime|null $deliveredAt
     */
    public function setDeliveredAt(?\DateTime $deliveredAt): self
    {
        $this->deliveredAt = $deliveredAt;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getDeliveryAttempts(): ?int
    {
        return $this->deliveryAttempts ?? null;
    }
    /**
     * @param int|null $deliveryAttempts
     */
    public function setDeliveryAttempts(?int $deliveryAttempts): self
    {
        $this->deliveryAttempts = $deliveryAttempts;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDeliveryError(): ?string
    {
        return $this->deliveryError ?? null;
    }
    /**
     * @param string|null $deliveryError
     */
    public function setDeliveryError(?string $deliveryError): self
    {
        $this->deliveryError = $deliveryError;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getFiredAt(): ?\DateTime
    {
        return $this->firedAt ?? null;
    }
    /**
     * @param \DateTime|null $firedAt
     */
    public function setFiredAt(?\DateTime $firedAt): self
    {
        $this->firedAt = $firedAt;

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
    public function getJobCode(): ?string
    {
        return $this->jobCode ?? null;
    }
    /**
     * @param string|null $jobCode
     */
    public function setJobCode(?string $jobCode): self
    {
        $this->jobCode = $jobCode;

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
    public function getScheduledJobId(): ?string
    {
        return $this->scheduledJobId ?? null;
    }
    /**
     * @param string|null $scheduledJobId
     */
    public function setScheduledJobId(?string $scheduledJobId): self
    {
        $this->scheduledJobId = $scheduledJobId;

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
    public function getTriggerKind(): ?string
    {
        return $this->triggerKind ?? null;
    }
    /**
     * @param string|null $triggerKind
     */
    public function setTriggerKind(?string $triggerKind): self
    {
        $this->triggerKind = $triggerKind;

        return $this;
    }
}