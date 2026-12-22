<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class MoveProviderRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Target identity provider id
     *
     * @var string|null
     */
    public ?string $identityProviderId;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'identityProviderId' => 'identityProviderId'];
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
    public function getIdentityProviderId(): ?string
    {
        return $this->identityProviderId ?? null;
    }
    /**
     * @param string|null $identityProviderId
     */
    public function setIdentityProviderId(?string $identityProviderId): self
    {
        $this->identityProviderId = $identityProviderId;

        return $this;
    }
}