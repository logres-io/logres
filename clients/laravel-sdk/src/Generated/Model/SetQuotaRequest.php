<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SetQuotaRequest implements AdditionalPropertiesInterface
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
     * The meter's code
     *
     * @var string|null
     */
    public ?string $meter;
    /**
     * The limit per UTC day; omitted is none
     *
     * @var int|null
     */
    public ?int $perDay;
    /**
     * The limit per UTC hour; omitted is none
     *
     * @var int|null
     */
    public ?int $perHour;
    /**
     * The limit per UTC calendar month; omitted is none
     *
     * @var int|null
     */
    public ?int $perMonth;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientId' => 'clientId', 'meter' => 'meter', 'perDay' => 'perDay', 'perHour' => 'perHour', 'perMonth' => 'perMonth'];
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
}