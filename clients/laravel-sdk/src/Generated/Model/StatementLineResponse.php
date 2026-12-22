<?php

namespace Logres\Generated\Model;

class StatementLineResponse
{
    /**
     * The sum of the adjustments landed on this statement, apart from quantity
     *
     * @var int|null
     */
    public ?int $adjustmentQuantity;
    /**
     * @var int|null
     */
    public ?int $adjustments;
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var int|null
     */
    public ?int $entries;
    /**
     * @var int|null
     */
    public ?int $lateEntries;
    /**
     * The part of quantity that arrived late (it happened in an earlier, closed month, or too far ahead)
     *
     * @var int|null
     */
    public ?int $lateQuantity;
    /**
     * @var string|null
     */
    public ?string $meter;
    /**
     * @var string|null
     */
    public ?string $meterName;
    /**
     * Counted in the month, late entries included
     *
     * @var int|null
     */
    public ?int $quantity;
    /**
     * @var string|null
     */
    public ?string $subdomain;
    /**
     * @var string|null
     */
    public ?string $unit;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getAdjustmentQuantity(): ?int
    {
        return $this->adjustmentQuantity ?? null;
    }
    /**
     * @param int|null $adjustmentQuantity
     */
    public function setAdjustmentQuantity(?int $adjustmentQuantity): self
    {
        $this->adjustmentQuantity = $adjustmentQuantity;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getAdjustments(): ?int
    {
        return $this->adjustments ?? null;
    }
    /**
     * @param int|null $adjustments
     */
    public function setAdjustments(?int $adjustments): self
    {
        $this->adjustments = $adjustments;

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
     * @return int|null
     */
    public function getEntries(): ?int
    {
        return $this->entries ?? null;
    }
    /**
     * @param int|null $entries
     */
    public function setEntries(?int $entries): self
    {
        $this->entries = $entries;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getLateEntries(): ?int
    {
        return $this->lateEntries ?? null;
    }
    /**
     * @param int|null $lateEntries
     */
    public function setLateEntries(?int $lateEntries): self
    {
        $this->lateEntries = $lateEntries;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getLateQuantity(): ?int
    {
        return $this->lateQuantity ?? null;
    }
    /**
     * @param int|null $lateQuantity
     */
    public function setLateQuantity(?int $lateQuantity): self
    {
        $this->lateQuantity = $lateQuantity;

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