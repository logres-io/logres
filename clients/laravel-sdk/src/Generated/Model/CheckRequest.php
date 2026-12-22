<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CheckRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The client's identifier (or its clt_ id)
     *
     * @var string|null
     */
    public ?string $clientCode;
    /**
     * A synced meter of the caller's application
     *
     * @var string|null
     */
    public ?string $meter;
    /**
     * What the work would use, 1 to 1000000000000
     *
     * @var int|null
     */
    public ?int $quantity;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientCode' => 'clientCode', 'meter' => 'meter', 'quantity' => 'quantity'];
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
    public function getClientCode(): ?string
    {
        return $this->clientCode ?? null;
    }
    /**
     * @param string|null $clientCode
     */
    public function setClientCode(?string $clientCode): self
    {
        $this->clientCode = $clientCode;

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
}