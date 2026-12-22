<?php

namespace Logres\Generated\Model;

class QuotaResponse
{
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
    public ?string $clientName;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $meter;
    /**
     * @var string|null
     */
    public ?string $meterName;
    /**
     * @var int|null
     */
    public ?int $perDay;
    /**
     * @var int|null
     */
    public ?int $perHour;
    /**
     * @var int|null
     */
    public ?int $perMonth;
    /**
     * @var string|null
     */
    public ?string $unit;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var string|null
     */
    public ?string $updatedBy;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
    public function getClientName(): ?string
    {
        return $this->clientName ?? null;
    }
    /**
     * @param string|null $clientName
     */
    public function setClientName(?string $clientName): self
    {
        $this->clientName = $clientName;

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
    public function getMeterName(): ?string
    {
        return $this->meterName ?? null;
    }
    /**
     * @param string|null $meterName
     */
    public function setMeterName(?string $meterName): self
    {
        $this->meterName = $meterName;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPerDay(): ?int
    {
        return $this->perDay ?? null;
    }
    /**
     * @param int|null $perDay
     */
    public function setPerDay(?int $perDay): self
    {
        $this->perDay = $perDay;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPerHour(): ?int
    {
        return $this->perHour ?? null;
    }
    /**
     * @param int|null $perHour
     */
    public function setPerHour(?int $perHour): self
    {
        $this->perHour = $perHour;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPerMonth(): ?int
    {
        return $this->perMonth ?? null;
    }
    /**
     * @param int|null $perMonth
     */
    public function setPerMonth(?int $perMonth): self
    {
        $this->perMonth = $perMonth;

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
}