<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateClientApplicationsRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<string>|null
     */
    public ?array $enabledApplicationIds;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'enabledApplicationIds' => 'enabledApplicationIds'];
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
     * @return list<string>|null
     */
    public function getEnabledApplicationIds(): ?array
    {
        return $this->enabledApplicationIds ?? null;
    }
    /**
     * @param list<string>|null $enabledApplicationIds
     */
    public function setEnabledApplicationIds(?array $enabledApplicationIds): self
    {
        $this->enabledApplicationIds = $enabledApplicationIds;

        return $this;
    }
}