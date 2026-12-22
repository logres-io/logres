<?php

namespace Logres\Generated\Model;

class MoveProviderResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $emailDomain;
    /**
     * @var string|null
     */
    public ?string $fromIdentityProviderId;
    /**
     * @var string|null
     */
    public ?string $mappingId;
    /**
     * @var string|null
     */
    public ?string $toIdentityProviderId;
    /**
     * OIDC-provisioned users converted back to internal auth (0 when moving to an OIDC provider)
     *
     * @var int|null
     */
    public ?int $usersReset;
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
    public function getEmailDomain(): ?string
    {
        return $this->emailDomain ?? null;
    }
    /**
     * @param string|null $emailDomain
     */
    public function setEmailDomain(?string $emailDomain): self
    {
        $this->emailDomain = $emailDomain;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getFromIdentityProviderId(): ?string
    {
        return $this->fromIdentityProviderId ?? null;
    }
    /**
     * @param string|null $fromIdentityProviderId
     */
    public function setFromIdentityProviderId(?string $fromIdentityProviderId): self
    {
        $this->fromIdentityProviderId = $fromIdentityProviderId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMappingId(): ?string
    {
        return $this->mappingId ?? null;
    }
    /**
     * @param string|null $mappingId
     */
    public function setMappingId(?string $mappingId): self
    {
        $this->mappingId = $mappingId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getToIdentityProviderId(): ?string
    {
        return $this->toIdentityProviderId ?? null;
    }
    /**
     * @param string|null $toIdentityProviderId
     */
    public function setToIdentityProviderId(?string $toIdentityProviderId): self
    {
        $this->toIdentityProviderId = $toIdentityProviderId;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getUsersReset(): ?int
    {
        return $this->usersReset ?? null;
    }
    /**
     * @param int|null $usersReset
     */
    public function setUsersReset(?int $usersReset): self
    {
        $this->usersReset = $usersReset;

        return $this;
    }
}