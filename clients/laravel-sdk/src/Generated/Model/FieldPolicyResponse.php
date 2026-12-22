<?php

namespace Logres\Generated\Model;

class FieldPolicyResponse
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
    public ?bool $badgeOnlyLogin;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var int|null
     */
    public ?int $hardLockThreshold;
    /**
     * @var int|null
     */
    public ?int $impersonationMaxSecs;
    /**
     * @var bool|null
     */
    public ?bool $isDefault;
    /**
     * @var list<string>|null
     */
    public ?array $lockedMembers;
    /**
     * @var int|null
     */
    public ?int $personalIdleSecs;
    /**
     * @var bool|null
     */
    public ?bool $photosEnabled;
    /**
     * @var int|null
     */
    public ?int $pinMinLength;
    /**
     * @var int|null
     */
    public ?int $pinReauthDays;
    /**
     * @var bool|null
     */
    public ?bool $requireAttestation;
    /**
     * @var bool|null
     */
    public ?bool $requireEnrolledDevice;
    /**
     * @var int|null
     */
    public ?int $sharedIdleSecs;
    /**
     * @var int|null
     */
    public ?int $shiftMaxSecs;
    /**
     * @var int|null
     */
    public ?int $softLockSecs;
    /**
     * @var int|null
     */
    public ?int $softLockThreshold;
    /**
     * @var int|null
     */
    public ?int $unenrolledIdleSecs;
    /**
     * @var string|null
     */
    public ?string $unlockKeyAttestation;
    /**
     * @var bool|null
     */
    public ?bool $unlockKeysEnabled;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var int|null
     */
    public ?int $workerCodeDigits;
    /**
     * @var bool|null
     */
    public ?bool $workerMaySetOwnPhoto;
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
    public function getBadgeOnlyLogin(): ?bool
    {
        return $this->badgeOnlyLogin ?? null;
    }
    /**
     * @param bool|null $badgeOnlyLogin
     */
    public function setBadgeOnlyLogin(?bool $badgeOnlyLogin): self
    {
        $this->badgeOnlyLogin = $badgeOnlyLogin;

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
     * @return int|null
     */
    public function getHardLockThreshold(): ?int
    {
        return $this->hardLockThreshold ?? null;
    }
    /**
     * @param int|null $hardLockThreshold
     */
    public function setHardLockThreshold(?int $hardLockThreshold): self
    {
        $this->hardLockThreshold = $hardLockThreshold;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getImpersonationMaxSecs(): ?int
    {
        return $this->impersonationMaxSecs ?? null;
    }
    /**
     * @param int|null $impersonationMaxSecs
     */
    public function setImpersonationMaxSecs(?int $impersonationMaxSecs): self
    {
        $this->impersonationMaxSecs = $impersonationMaxSecs;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getIsDefault(): ?bool
    {
        return $this->isDefault ?? null;
    }
    /**
     * @param bool|null $isDefault
     */
    public function setIsDefault(?bool $isDefault): self
    {
        $this->isDefault = $isDefault;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getLockedMembers(): ?array
    {
        return $this->lockedMembers ?? null;
    }
    /**
     * @param list<string>|null $lockedMembers
     */
    public function setLockedMembers(?array $lockedMembers): self
    {
        $this->lockedMembers = $lockedMembers;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPersonalIdleSecs(): ?int
    {
        return $this->personalIdleSecs ?? null;
    }
    /**
     * @param int|null $personalIdleSecs
     */
    public function setPersonalIdleSecs(?int $personalIdleSecs): self
    {
        $this->personalIdleSecs = $personalIdleSecs;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getPhotosEnabled(): ?bool
    {
        return $this->photosEnabled ?? null;
    }
    /**
     * @param bool|null $photosEnabled
     */
    public function setPhotosEnabled(?bool $photosEnabled): self
    {
        $this->photosEnabled = $photosEnabled;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPinMinLength(): ?int
    {
        return $this->pinMinLength ?? null;
    }
    /**
     * @param int|null $pinMinLength
     */
    public function setPinMinLength(?int $pinMinLength): self
    {
        $this->pinMinLength = $pinMinLength;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPinReauthDays(): ?int
    {
        return $this->pinReauthDays ?? null;
    }
    /**
     * @param int|null $pinReauthDays
     */
    public function setPinReauthDays(?int $pinReauthDays): self
    {
        $this->pinReauthDays = $pinReauthDays;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRequireAttestation(): ?bool
    {
        return $this->requireAttestation ?? null;
    }
    /**
     * @param bool|null $requireAttestation
     */
    public function setRequireAttestation(?bool $requireAttestation): self
    {
        $this->requireAttestation = $requireAttestation;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRequireEnrolledDevice(): ?bool
    {
        return $this->requireEnrolledDevice ?? null;
    }
    /**
     * @param bool|null $requireEnrolledDevice
     */
    public function setRequireEnrolledDevice(?bool $requireEnrolledDevice): self
    {
        $this->requireEnrolledDevice = $requireEnrolledDevice;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSharedIdleSecs(): ?int
    {
        return $this->sharedIdleSecs ?? null;
    }
    /**
     * @param int|null $sharedIdleSecs
     */
    public function setSharedIdleSecs(?int $sharedIdleSecs): self
    {
        $this->sharedIdleSecs = $sharedIdleSecs;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getShiftMaxSecs(): ?int
    {
        return $this->shiftMaxSecs ?? null;
    }
    /**
     * @param int|null $shiftMaxSecs
     */
    public function setShiftMaxSecs(?int $shiftMaxSecs): self
    {
        $this->shiftMaxSecs = $shiftMaxSecs;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSoftLockSecs(): ?int
    {
        return $this->softLockSecs ?? null;
    }
    /**
     * @param int|null $softLockSecs
     */
    public function setSoftLockSecs(?int $softLockSecs): self
    {
        $this->softLockSecs = $softLockSecs;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSoftLockThreshold(): ?int
    {
        return $this->softLockThreshold ?? null;
    }
    /**
     * @param int|null $softLockThreshold
     */
    public function setSoftLockThreshold(?int $softLockThreshold): self
    {
        $this->softLockThreshold = $softLockThreshold;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getUnenrolledIdleSecs(): ?int
    {
        return $this->unenrolledIdleSecs ?? null;
    }
    /**
     * @param int|null $unenrolledIdleSecs
     */
    public function setUnenrolledIdleSecs(?int $unenrolledIdleSecs): self
    {
        $this->unenrolledIdleSecs = $unenrolledIdleSecs;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUnlockKeyAttestation(): ?string
    {
        return $this->unlockKeyAttestation ?? null;
    }
    /**
     * @param string|null $unlockKeyAttestation
     */
    public function setUnlockKeyAttestation(?string $unlockKeyAttestation): self
    {
        $this->unlockKeyAttestation = $unlockKeyAttestation;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getUnlockKeysEnabled(): ?bool
    {
        return $this->unlockKeysEnabled ?? null;
    }
    /**
     * @param bool|null $unlockKeysEnabled
     */
    public function setUnlockKeysEnabled(?bool $unlockKeysEnabled): self
    {
        $this->unlockKeysEnabled = $unlockKeysEnabled;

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
     * @return int|null
     */
    public function getWorkerCodeDigits(): ?int
    {
        return $this->workerCodeDigits ?? null;
    }
    /**
     * @param int|null $workerCodeDigits
     */
    public function setWorkerCodeDigits(?int $workerCodeDigits): self
    {
        $this->workerCodeDigits = $workerCodeDigits;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getWorkerMaySetOwnPhoto(): ?bool
    {
        return $this->workerMaySetOwnPhoto ?? null;
    }
    /**
     * @param bool|null $workerMaySetOwnPhoto
     */
    public function setWorkerMaySetOwnPhoto(?bool $workerMaySetOwnPhoto): self
    {
        $this->workerMaySetOwnPhoto = $workerMaySetOwnPhoto;

        return $this;
    }
}