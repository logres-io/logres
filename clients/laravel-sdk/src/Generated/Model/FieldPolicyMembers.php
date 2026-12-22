<?php

namespace Logres\Generated\Model;

class FieldPolicyMembers
{
    /**
     * @var FieldPolicyBoolMember|null
     */
    public ?FieldPolicyBoolMember $badgeOnlyLogin;
    /**
     * @var FieldPolicyIntMember|null
     */
    public ?FieldPolicyIntMember $personalIdleSecs;
    /**
     * @var FieldPolicyBoolMember|null
     */
    public ?FieldPolicyBoolMember $photosEnabled;
    /**
     * @var FieldPolicyBoolMember|null
     */
    public ?FieldPolicyBoolMember $requireEnrolledDevice;
    /**
     * @var FieldPolicyIntMember|null
     */
    public ?FieldPolicyIntMember $sharedIdleSecs;
    /**
     * @var FieldPolicyIntMember|null
     */
    public ?FieldPolicyIntMember $shiftMaxSecs;
    /**
     * @var FieldPolicyIntMember|null
     */
    public ?FieldPolicyIntMember $unenrolledIdleSecs;
    /**
     * @var FieldPolicyBoolMember|null
     */
    public ?FieldPolicyBoolMember $unlockKeysEnabled;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return FieldPolicyBoolMember|null
     */
    public function getBadgeOnlyLogin(): ?\Logres\Generated\Model\FieldPolicyBoolMember
    {
        return $this->badgeOnlyLogin ?? null;
    }
    /**
     * @param FieldPolicyBoolMember|null $badgeOnlyLogin
     */
    public function setBadgeOnlyLogin(?\Logres\Generated\Model\FieldPolicyBoolMember $badgeOnlyLogin): self
    {
        $this->badgeOnlyLogin = $badgeOnlyLogin;

        return $this;
    }
    /**
     * @return FieldPolicyIntMember|null
     */
    public function getPersonalIdleSecs(): ?\Logres\Generated\Model\FieldPolicyIntMember
    {
        return $this->personalIdleSecs ?? null;
    }
    /**
     * @param FieldPolicyIntMember|null $personalIdleSecs
     */
    public function setPersonalIdleSecs(?\Logres\Generated\Model\FieldPolicyIntMember $personalIdleSecs): self
    {
        $this->personalIdleSecs = $personalIdleSecs;

        return $this;
    }
    /**
     * @return FieldPolicyBoolMember|null
     */
    public function getPhotosEnabled(): ?\Logres\Generated\Model\FieldPolicyBoolMember
    {
        return $this->photosEnabled ?? null;
    }
    /**
     * @param FieldPolicyBoolMember|null $photosEnabled
     */
    public function setPhotosEnabled(?\Logres\Generated\Model\FieldPolicyBoolMember $photosEnabled): self
    {
        $this->photosEnabled = $photosEnabled;

        return $this;
    }
    /**
     * @return FieldPolicyBoolMember|null
     */
    public function getRequireEnrolledDevice(): ?\Logres\Generated\Model\FieldPolicyBoolMember
    {
        return $this->requireEnrolledDevice ?? null;
    }
    /**
     * @param FieldPolicyBoolMember|null $requireEnrolledDevice
     */
    public function setRequireEnrolledDevice(?\Logres\Generated\Model\FieldPolicyBoolMember $requireEnrolledDevice): self
    {
        $this->requireEnrolledDevice = $requireEnrolledDevice;

        return $this;
    }
    /**
     * @return FieldPolicyIntMember|null
     */
    public function getSharedIdleSecs(): ?\Logres\Generated\Model\FieldPolicyIntMember
    {
        return $this->sharedIdleSecs ?? null;
    }
    /**
     * @param FieldPolicyIntMember|null $sharedIdleSecs
     */
    public function setSharedIdleSecs(?\Logres\Generated\Model\FieldPolicyIntMember $sharedIdleSecs): self
    {
        $this->sharedIdleSecs = $sharedIdleSecs;

        return $this;
    }
    /**
     * @return FieldPolicyIntMember|null
     */
    public function getShiftMaxSecs(): ?\Logres\Generated\Model\FieldPolicyIntMember
    {
        return $this->shiftMaxSecs ?? null;
    }
    /**
     * @param FieldPolicyIntMember|null $shiftMaxSecs
     */
    public function setShiftMaxSecs(?\Logres\Generated\Model\FieldPolicyIntMember $shiftMaxSecs): self
    {
        $this->shiftMaxSecs = $shiftMaxSecs;

        return $this;
    }
    /**
     * @return FieldPolicyIntMember|null
     */
    public function getUnenrolledIdleSecs(): ?\Logres\Generated\Model\FieldPolicyIntMember
    {
        return $this->unenrolledIdleSecs ?? null;
    }
    /**
     * @param FieldPolicyIntMember|null $unenrolledIdleSecs
     */
    public function setUnenrolledIdleSecs(?\Logres\Generated\Model\FieldPolicyIntMember $unenrolledIdleSecs): self
    {
        $this->unenrolledIdleSecs = $unenrolledIdleSecs;

        return $this;
    }
    /**
     * @return FieldPolicyBoolMember|null
     */
    public function getUnlockKeysEnabled(): ?\Logres\Generated\Model\FieldPolicyBoolMember
    {
        return $this->unlockKeysEnabled ?? null;
    }
    /**
     * @param FieldPolicyBoolMember|null $unlockKeysEnabled
     */
    public function setUnlockKeysEnabled(?\Logres\Generated\Model\FieldPolicyBoolMember $unlockKeysEnabled): self
    {
        $this->unlockKeysEnabled = $unlockKeysEnabled;

        return $this;
    }
}