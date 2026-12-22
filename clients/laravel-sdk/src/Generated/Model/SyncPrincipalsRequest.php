<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SyncPrincipalsRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<SyncPrincipalInputRequest>|null
     */
    public ?array $principals;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'principals' => 'principals'];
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
     * @return list<SyncPrincipalInputRequest>|null
     */
    public function getPrincipals(): ?array
    {
        return $this->principals ?? null;
    }
    /**
     * @param list<SyncPrincipalInputRequest>|null $principals
     */
    public function setPrincipals(?array $principals): self
    {
        $this->principals = $principals;

        return $this;
    }
}