<?php

namespace Logres\Generated\Model;

class FieldPolicyOverrideValues
{
    /**
     * @var bool|null
     */
    public ?bool $badgeOnlyLogin;
    /**
     * 60 to 86400
     *
     * @var int|null
     */
    public ?int $personalIdleSecs;
    /**
     * @var bool|null
     */
    public ?bool $photosEnabled;
    /**
     * @var bool|null
     */
    public ?bool $requireEnrolledDevice;
    /**
     * 60 to 86400
     *
     * @var int|null
     */
    public ?int $sharedIdleSecs;
    /**
     * 3600 to 86400
     *
     * @var int|null
     */
    public ?int $shiftMaxSecs;
    /**
     * 60 to 86400
     *
     * @var int|null
     */
    public ?int $unenrolledIdleSecs;
    /**
     * @var bool|null
     */
    public ?bool $unlockKeysEnabled;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
}