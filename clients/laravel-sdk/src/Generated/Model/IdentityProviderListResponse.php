<?php

namespace Logres\Generated\Model;

class IdentityProviderListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<IdentityProviderResponse>|null
     */
    public ?array $identityProviders;
    /**
     * @var int|null
     */
    public ?int $total;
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
     * @return list<IdentityProviderResponse>|null
     */
    public function getIdentityProviders(): ?array
    {
        return $this->identityProviders ?? null;
    }
    /**
     * @param list<IdentityProviderResponse>|null $identityProviders
     */
    public function setIdentityProviders(?array $identityProviders): self
    {
        $this->identityProviders = $identityProviders;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getTotal(): ?int
    {
        return $this->total ?? null;
    }
    /**
     * @param int|null $total
     */
    public function setTotal(?int $total): self
    {
        $this->total = $total;

        return $this;
    }
}