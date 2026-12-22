<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class PutFieldPolicyRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Let a badge sign in without a PIN on an enrolled device (default false)
     *
     * @var bool|null
     */
    public ?bool $badgeOnlyLogin;
    /**
     * softLockThreshold to 50 (default 10)
     *
     * @var int|null
     */
    public ?int $hardLockThreshold;
    /**
     * 300 to 43200 (default 14400)
     *
     * @var int|null
     */
    public ?int $impersonationMaxSecs;
    /**
     * 60 to 86400 (default 7200)
     *
     * @var int|null
     */
    public ?int $personalIdleSecs;
    /**
     * Field-worker photos for this client (default true). False hides them: none can be set and none is shown, but the stored photos are kept (DELETE /api/field-policies/{clientId}/photos deletes them)
     *
     * @var bool|null
     */
    public ?bool $photosEnabled;
    /**
     * 4 to 12 (default 6)
     *
     * @var int|null
     */
    public ?int $pinMinLength;
    /**
     * 0 to 90 (default 0): the days an unlock key signs a worker in after they last entered their PIN on the device; 0 forces no periodic PIN
     *
     * @var int|null
     */
    public ?int $pinReauthDays;
    /**
     * @var bool|null
     */
    public ?bool $requireAttestation;
    /**
     * Refuse sign-in from a key that is not an enrolled device (default false)
     *
     * @var bool|null
     */
    public ?bool $requireEnrolledDevice;
    /**
     * 60 to 86400 (default 900)
     *
     * @var int|null
     */
    public ?int $sharedIdleSecs;
    /**
     * 3600 to 86400 (default 50400)
     *
     * @var int|null
     */
    public ?int $shiftMaxSecs;
    /**
     * 30 to 86400 (default 900)
     *
     * @var int|null
     */
    public ?int $softLockSecs;
    /**
     * 1 to 20 (default 5)
     *
     * @var int|null
     */
    public ?int $softLockThreshold;
    /**
     * 60 to 86400 (default 900)
     *
     * @var int|null
     */
    public ?int $unenrolledIdleSecs;
    /**
     * NONE (default): an unlock key's attestation is recorded, not enforced. REQUIRED: only a key with a trusted Android key attestation (secure hardware, strong biometric for every use) may be registered; needs FC_FIELD_ATTESTATION_ROOTS, and switching to it revokes the client's keys that do not meet it
     *
     * @var string|null
     */
    public ?string $unlockKeyAttestation;
    /**
     * Let a worker register an unlock key on a PERSONAL device and sign in again with a fingerprint or face (default false). Switching it off revokes every unlock key of the client
     *
     * @var bool|null
     */
    public ?bool $unlockKeysEnabled;
    /**
     * Digits after the three letters of a worker code the platform generates, 3 to 6 (default 3); applies to codes generated afterwards only
     *
     * @var int|null
     */
    public ?int $workerCodeDigits;
    /**
     * Let a signed-in worker set and remove their own photo from the device (default false)
     *
     * @var bool|null
     */
    public ?bool $workerMaySetOwnPhoto;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'badgeOnlyLogin' => 'badgeOnlyLogin', 'hardLockThreshold' => 'hardLockThreshold', 'impersonationMaxSecs' => 'impersonationMaxSecs', 'personalIdleSecs' => 'personalIdleSecs', 'photosEnabled' => 'photosEnabled', 'pinMinLength' => 'pinMinLength', 'pinReauthDays' => 'pinReauthDays', 'requireAttestation' => 'requireAttestation', 'requireEnrolledDevice' => 'requireEnrolledDevice', 'sharedIdleSecs' => 'sharedIdleSecs', 'shiftMaxSecs' => 'shiftMaxSecs', 'softLockSecs' => 'softLockSecs', 'softLockThreshold' => 'softLockThreshold', 'unenrolledIdleSecs' => 'unenrolledIdleSecs', 'unlockKeyAttestation' => 'unlockKeyAttestation', 'unlockKeysEnabled' => 'unlockKeysEnabled', 'workerCodeDigits' => 'workerCodeDigits', 'workerMaySetOwnPhoto' => 'workerMaySetOwnPhoto'];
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