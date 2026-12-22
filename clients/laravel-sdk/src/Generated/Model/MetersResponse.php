<?php

namespace Logres\Generated\Model;

class MetersResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<MeterResponse>|null
     */
    public ?array $meters;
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
     * @return list<MeterResponse>|null
     */
    public function getMeters(): ?array
    {
        return $this->meters ?? null;
    }
    /**
     * @param list<MeterResponse>|null $meters
     */
    public function setMeters(?array $meters): self
    {
        $this->meters = $meters;

        return $this;
    }
}