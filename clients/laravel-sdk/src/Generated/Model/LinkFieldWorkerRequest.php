<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class LinkFieldWorkerRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The platform user (a USER, active, able to access the worker's client)
     *
     * @var string|null
     */
    public ?string $principalId;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'principalId' => 'principalId'];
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
    public function getPrincipalId(): ?string
    {
        return $this->principalId ?? null;
    }
    /**
     * @param string|null $principalId
     */
    public function setPrincipalId(?string $principalId): self
    {
        $this->principalId = $principalId;

        return $this;
    }
}