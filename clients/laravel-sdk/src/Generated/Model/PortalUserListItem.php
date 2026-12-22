<?php

namespace Logres\Generated\Model;

class PortalUserListItem
{
    /**
     * @var list<PortalUserAppRef>|null
     */
    public ?array $apps;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * @var bool|null
     */
    public ?bool $hasPassword;
    /**
     * @var string|null
     */
    public ?string $identityId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $inviteExpiresAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $invitedAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastLoginAt;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $source;
    /**
     * @var string|null
     */
    public ?string $state;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<PortalUserAppRef>|null
     */
    public function getApps(): ?array
    {
        return $this->apps ?? null;
    }
    /**
     * @param list<PortalUserAppRef>|null $apps
     */
    public function setApps(?array $apps): self
    {
        $this->apps = $apps;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt ?? null;
    }
    /**
     * @param \DateTime|null $createdAt
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email ?? null;
    }
    /**
     * @param string|null $email
     */
    public function setEmail(?string $email): self
    {
        $this->email = $email;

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
     * @return \DateTime|null
     */
    public function getInviteExpiresAt(): ?\DateTime
    {
        return $this->inviteExpiresAt ?? null;
    }
    /**
     * @param \DateTime|null $inviteExpiresAt
     */
    public function setInviteExpiresAt(?\DateTime $inviteExpiresAt): self
    {
        $this->inviteExpiresAt = $inviteExpiresAt;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getInvitedAt(): ?\DateTime
    {
        return $this->invitedAt ?? null;
    }
    /**
     * @param \DateTime|null $invitedAt
     */
    public function setInvitedAt(?\DateTime $invitedAt): self
    {
        $this->invitedAt = $invitedAt;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getLastLoginAt(): ?\DateTime
    {
        return $this->lastLoginAt ?? null;
    }
    /**
     * @param \DateTime|null $lastLoginAt
     */
    public function setLastLoginAt(?\DateTime $lastLoginAt): self
    {
        $this->lastLoginAt = $lastLoginAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source ?? null;
    }
    /**
     * @param string|null $source
     */
    public function setSource(?string $source): self
    {
        $this->source = $source;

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
    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }
    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt ?? null;
    }
    /**
     * @param \DateTime|null $updatedAt
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}