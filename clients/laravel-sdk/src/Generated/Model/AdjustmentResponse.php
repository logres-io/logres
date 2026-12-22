<?php

namespace Logres\Generated\Model;

class AdjustmentResponse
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
     * @var string|null
     */
    public ?string $clientIdentifier;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $createdBy;
    /**
     * @var string|null
     */
    public ?string $forPeriod;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $meter;
    /**
     * The statement it lands on, YYYY-MM
     *
     * @var string|null
     */
    public ?string $period;
    /**
     * @var int|null
     */
    public ?int $quantity;
    /**
     * @var string|null
     */
    public ?string $reason;
    /**
     * @var string|null
     */
    public ?string $unit;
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
     * @return string|null
     */
    public function getForPeriod(): ?string
    {
        return $this->forPeriod ?? null;
    }
    /**
     * @param string|null $forPeriod
     */
    public function setForPeriod(?string $forPeriod): self
    {
        $this->forPeriod = $forPeriod;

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
    public function getMeter(): ?string
    {
        return $this->meter ?? null;
    }
    /**
     * @param string|null $meter
     */
    public function setMeter(?string $meter): self
    {
        $this->meter = $meter;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPeriod(): ?string
    {
        return $this->period ?? null;
    }
    /**
     * @param string|null $period
     */
    public function setPeriod(?string $period): self
    {
        $this->period = $period;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getQuantity(): ?int
    {
        return $this->quantity ?? null;
    }
    /**
     * @param int|null $quantity
     */
    public function setQuantity(?int $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason ?? null;
    }
    /**
     * @param string|null $reason
     */
    public function setReason(?string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUnit(): ?string
    {
        return $this->unit ?? null;
    }
    /**
     * @param string|null $unit
     */
    public function setUnit(?string $unit): self
    {
        $this->unit = $unit;

        return $this;
    }
}