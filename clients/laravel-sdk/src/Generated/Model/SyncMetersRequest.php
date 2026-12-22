<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SyncMetersRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<SyncMeterRequest>|null
     */
    public ?array $meters;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'meters' => 'meters'];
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
     * @return list<SyncMeterRequest>|null
     */
    public function getMeters(): ?array
    {
        return $this->meters ?? null;
    }
    /**
     * @param list<SyncMeterRequest>|null $meters
     */
    public function setMeters(?array $meters): self
    {
        $this->meters = $meters;

        return $this;
    }
}