<?php

namespace Logres\Generated\Model;

class PortalUserResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var bool|null
     */
    public ?bool $created;
    /**
     * @var bool|null
     */
    public ?bool $hasPassword;
    /**
     * @var string|null
     */
    public ?string $identityId;
    /**
     * @var string|null
     */
    public ?string $inviteUrl;
    /**
     * @var bool|null
     */
    public ?bool $invited;
    /**
     * @var string|null
     */
    public ?string $portalAppCode;
    /**
     * @var bool|null
     */
    public ?bool $ssoManaged;
    /**
     * @var string|null
     */
    public ?string $state;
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
     * @return bool|null
     */
    public function getCreated(): ?bool
    {
        return $this->created ?? null;
    }
    /**
     * @param bool|null $created
     */
    public function setCreated(?bool $created): self
    {
        $this->created = $created;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHasPassword(): ?bool
    {
        return $this->hasPassword ?? null;
    }
    /**
     * @param bool|null $hasPassword
     */
    public function setHasPassword(?bool $hasPassword): self
    {
        $this->hasPassword = $hasPassword;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIdentityId(): ?string
    {
        return $this->identityId ?? null;
    }
    /**
     * @param string|null $identityId
     */
    public function setIdentityId(?string $identityId): self
    {
        $this->identityId = $identityId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getInviteUrl(): ?string
    {
        return $this->inviteUrl ?? null;
    }
    /**
     * @param string|null $inviteUrl
     */
    public function setInviteUrl(?string $inviteUrl): self
    {
        $this->inviteUrl = $inviteUrl;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getInvited(): ?bool
    {
        return $this->invited ?? null;
    }
    /**
     * @param bool|null $invited
     */
    public function setInvited(?bool $invited): self
    {
        $this->invited = $invited;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPortalAppCode(): ?string
    {
        return $this->portalAppCode ?? null;
    }
    /**
     * @param string|null $portalAppCode
     */
    public function setPortalAppCode(?string $portalAppCode): self
    {
        $this->portalAppCode = $portalAppCode;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSsoManaged(): ?bool
    {
        return $this->ssoManaged ?? null;
    }
    /**
     * @param bool|null $ssoManaged
     */
    public function setSsoManaged(?bool $ssoManaged): self
    {
        $this->ssoManaged = $ssoManaged;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getState(): ?string
    {
        return $this->state ?? null;
    }
    /**
     * @param string|null $state
     */
    public function setState(?string $state): self
    {
        $this->state = $state;

        return $this;
    }
}