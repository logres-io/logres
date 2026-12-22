<?php

namespace Logres\Generated\Model;

class FieldWorkerResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<FieldWorkerAppRef>|null
     */
    public ?array $apps;
    /**
     * @var FieldWorkerBadgeRef|null
     */
    public ?FieldWorkerBadgeRef $badge;
    /**
     * @var bool|null
     */
    public ?bool $canImpersonate;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var bool|null
     */
    public ?bool $created;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * @var int|null
     */
    public ?int $failedSinceSuccess;
    /**
     * @var bool|null
     */
    public ?bool $hardLocked;
    /**
     * @var bool|null
     */
    public ?bool $hasPin;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var bool|null
     */
    public ?bool $isShared;
    /**
     * @var bool|null
     */
    public ?bool $isTest;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastLoginAt;
    /**
     * @var FieldLinkedPrincipalRef|null
     */
    public ?FieldLinkedPrincipalRef $linkedPrincipal;
    /**
     * @var bool|null
     */
    public ?bool $locked;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lockedUntil;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $phone;
    /**
     * @var FieldWorkerPhoto|null
     */
    public ?FieldWorkerPhoto $photo;
    /**
     * @var bool|null
     */
    public ?bool $pinChangeRequired;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var string|null
     */
    public ?string $workerCode;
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
     * @return list<FieldWorkerAppRef>|null
     */
    public function getApps(): ?array
    {
        return $this->apps ?? null;
    }
    /**
     * @param list<FieldWorkerAppRef>|null $apps
     */
    public function setApps(?array $apps): self
    {
        $this->apps = $apps;

        return $this;
    }
    /**
     * @return FieldWorkerBadgeRef|null
     */
    public function getBadge(): ?\Logres\Generated\Model\FieldWorkerBadgeRef
    {
        return $this->badge ?? null;
    }
    /**
     * @param FieldWorkerBadgeRef|null $badge
     */
    public function setBadge(?\Logres\Generated\Model\FieldWorkerBadgeRef $badge): self
    {
        $this->badge = $badge;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getCanImpersonate(): ?bool
    {
        return $this->canImpersonate ?? null;
    }
    /**
     * @param bool|null $canImpersonate
     */
    public function setCanImpersonate(?bool $canImpersonate): self
    {
        $this->canImpersonate = $canImpersonate;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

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
     * @return int|null
     */
    public function getFailedSinceSuccess(): ?int
    {
        return $this->failedSinceSuccess ?? null;
    }
    /**
     * @param int|null $failedSinceSuccess
     */
    public function setFailedSinceSuccess(?int $failedSinceSuccess): self
    {
        $this->failedSinceSuccess = $failedSinceSuccess;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHardLocked(): ?bool
    {
        return $this->hardLocked ?? null;
    }
    /**
     * @param bool|null $hardLocked
     */
    public function setHardLocked(?bool $hardLocked): self
    {
        $this->hardLocked = $hardLocked;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHasPin(): ?bool
    {
        return $this->hasPin ?? null;
    }
    /**
     * @param bool|null $hasPin
     */
    public function setHasPin(?bool $hasPin): self
    {
        $this->hasPin = $hasPin;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getIsShared(): ?bool
    {
        return $this->isShared ?? null;
    }
    /**
     * @param bool|null $isShared
     */
    public function setIsShared(?bool $isShared): self
    {
        $this->isShared = $isShared;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getIsTest(): ?bool
    {
        return $this->isTest ?? null;
    }
    /**
     * @param bool|null $isTest
     */
    public function setIsTest(?bool $isTest): self
    {
        $this->isTest = $isTest;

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
     * @return FieldLinkedPrincipalRef|null
     */
    public function getLinkedPrincipal(): ?\Logres\Generated\Model\FieldLinkedPrincipalRef
    {
        return $this->linkedPrincipal ?? null;
    }
    /**
     * @param FieldLinkedPrincipalRef|null $linkedPrincipal
     */
    public function setLinkedPrincipal(?\Logres\Generated\Model\FieldLinkedPrincipalRef $linkedPrincipal): self
    {
        $this->linkedPrincipal = $linkedPrincipal;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getLocked(): ?bool
    {
        return $this->locked ?? null;
    }
    /**
     * @param bool|null $locked
     */
    public function setLocked(?bool $locked): self
    {
        $this->locked = $locked;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getLockedUntil(): ?\DateTime
    {
        return $this->lockedUntil ?? null;
    }
    /**
     * @param \DateTime|null $lockedUntil
     */
    public function setLockedUntil(?\DateTime $lockedUntil): self
    {
        $this->lockedUntil = $lockedUntil;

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
    public function getPhone(): ?string
    {
        return $this->phone ?? null;
    }
    /**
     * @param string|null $phone
     */
    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }
    /**
     * @return FieldWorkerPhoto|null
     */
    public function getPhoto(): ?\Logres\Generated\Model\FieldWorkerPhoto
    {
        return $this->photo ?? null;
    }
    /**
     * @param FieldWorkerPhoto|null $photo
     */
    public function setPhoto(?\Logres\Generated\Model\FieldWorkerPhoto $photo): self
    {
        $this->photo = $photo;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getPinChangeRequired(): ?bool
    {
        return $this->pinChangeRequired ?? null;
    }
    /**
     * @param bool|null $pinChangeRequired
     */
    public function setPinChangeRequired(?bool $pinChangeRequired): self
    {
        $this->pinChangeRequired = $pinChangeRequired;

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
    /**
     * @return string|null
     */
    public function getWorkerCode(): ?string
    {
        return $this->workerCode ?? null;
    }
    /**
     * @param string|null $workerCode
     */
    public function setWorkerCode(?string $workerCode): self
    {
        $this->workerCode = $workerCode;

        return $this;
    }
}