<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class AdjustmentRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The client's id or identifier
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * The month corrected, YYYY-MM; the adjustment lands on its statement while that is open, else on the current month's
     *
     * @var string|null
     */
    public ?string $forPeriod;
    /**
     * The meter's code
     *
     * @var string|null
     */
    public ?string $meter;
    /**
     * Non-zero, at most 1000000000000 either way; negative takes usage off
     *
     * @var int|null
     */
    public ?int $quantity;
    /**
     * 1 to 500 characters
     *
     * @var string|null
     */
    public ?string $reason;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientId' => 'clientId', 'forPeriod' => 'forPeriod', 'meter' => 'meter', 'quantity' => 'quantity', 'reason' => 'reason'];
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
}