<?php

namespace Logres\Generated\Model;

class FieldUnlockKeyAttestation
{
    /**
     * @var string|null
     */
    public ?string $attestationSecurityLevel;
    /**
     * @var int|null
     */
    public ?int $attestationVersion;
    /**
     * Secure hardware requires user authentication for every use of the key
     *
     * @var bool|null
     */
    public ?bool $authPerUse;
    /**
     * Only a strong biometric unlocks the key (no device PIN or pattern)
     *
     * @var bool|null
     */
    public ?bool $biometricOnly;
    /**
     * The attestation was made for the session that registered the key
     *
     * @var bool|null
     */
    public ?bool $challengeMatches;
    /**
     * When the chain was checked (the registration)
     *
     * @var \DateTime|null
     */
    public ?\DateTime $checkedAt;
    /**
     * The chain's certificates were within their validity at registration (checked once)
     *
     * @var string|null
     */
    public ?string $dates;
    /**
     * @var string|null
     */
    public ?string $datesProblem;
    /**
     * @var string|null
     */
    public ?string $format;
    /**
     * @var bool|null
     */
    public ?bool $meetsRequirement;
    /**
     * Why a chain is MALFORMED
     *
     * @var string|null
     */
    public ?string $problem;
    /**
     * How the attestation key reached the phone: FACTORY (expired certificates still trusted) or REMOTE (Remote Key Provisioning, dates always checked)
     *
     * @var string|null
     */
    public ?string $provisioning;
    /**
     * What the attestation key status list said at registration
     *
     * @var string|null
     */
    public ?string $revocation;
    /**
     * Hex SHA-256 of the chain root's public key
     *
     * @var string|null
     */
    public ?string $rootFingerprint;
    /**
     * Where Android says the key lives
     *
     * @var string|null
     */
    public ?string $securityLevel;
    /**
     * A P-256 signing key in secure hardware
     *
     * @var bool|null
     */
    public ?bool $signP256;
    /**
     * NONE: no chain was sent (iOS has none). MALFORMED: the chain could not be checked. UNTRUSTED: well formed, root not configured. TRUSTED: the root is one of FC_FIELD_ATTESTATION_ROOTS
     *
     * @var string|null
     */
    public ?string $verdict;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAttestationSecurityLevel(): ?string
    {
        return $this->attestationSecurityLevel ?? null;
    }
    /**
     * @param string|null $attestationSecurityLevel
     */
    public function setAttestationSecurityLevel(?string $attestationSecurityLevel): self
    {
        $this->attestationSecurityLevel = $attestationSecurityLevel;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getAttestationVersion(): ?int
    {
        return $this->attestationVersion ?? null;
    }
    /**
     * @param int|null $attestationVersion
     */
    public function setAttestationVersion(?int $attestationVersion): self
    {
        $this->attestationVersion = $attestationVersion;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getAuthPerUse(): ?bool
    {
        return $this->authPerUse ?? null;
    }
    /**
     * @param bool|null $authPerUse
     */
    public function setAuthPerUse(?bool $authPerUse): self
    {
        $this->authPerUse = $authPerUse;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getBiometricOnly(): ?bool
    {
        return $this->biometricOnly ?? null;
    }
    /**
     * @param bool|null $biometricOnly
     */
    public function setBiometricOnly(?bool $biometricOnly): self
    {
        $this->biometricOnly = $biometricOnly;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getChallengeMatches(): ?bool
    {
        return $this->challengeMatches ?? null;
    }
    /**
     * @param bool|null $challengeMatches
     */
    public function setChallengeMatches(?bool $challengeMatches): self
    {
        $this->challengeMatches = $challengeMatches;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getCheckedAt(): ?\DateTime
    {
        return $this->checkedAt ?? null;
    }
    /**
     * @param \DateTime|null $checkedAt
     */
    public function setCheckedAt(?\DateTime $checkedAt): self
    {
        $this->checkedAt = $checkedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDates(): ?string
    {
        return $this->dates ?? null;
    }
    /**
     * @param string|null $dates
     */
    public function setDates(?string $dates): self
    {
        $this->dates = $dates;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDatesProblem(): ?string
    {
        return $this->datesProblem ?? null;
    }
    /**
     * @param string|null $datesProblem
     */
    public function setDatesProblem(?string $datesProblem): self
    {
        $this->datesProblem = $datesProblem;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getFormat(): ?string
    {
        return $this->format ?? null;
    }
    /**
     * @param string|null $format
     */
    public function setFormat(?string $format): self
    {
        $this->format = $format;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getMeetsRequirement(): ?bool
    {
        return $this->meetsRequirement ?? null;
    }
    /**
     * @param bool|null $meetsRequirement
     */
    public function setMeetsRequirement(?bool $meetsRequirement): self
    {
        $this->meetsRequirement = $meetsRequirement;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getProblem(): ?string
    {
        return $this->problem ?? null;
    }
    /**
     * @param string|null $problem
     */
    public function setProblem(?string $problem): self
    {
        $this->problem = $problem;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getProvisioning(): ?string
    {
        return $this->provisioning ?? null;
    }
    /**
     * @param string|null $provisioning
     */
    public function setProvisioning(?string $provisioning): self
    {
        $this->provisioning = $provisioning;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRevocation(): ?string
    {
        return $this->revocation ?? null;
    }
    /**
     * @param string|null $revocation
     */
    public function setRevocation(?string $revocation): self
    {
        $this->revocation = $revocation;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRootFingerprint(): ?string
    {
        return $this->rootFingerprint ?? null;
    }
    /**
     * @param string|null $rootFingerprint
     */
    public function setRootFingerprint(?string $rootFingerprint): self
    {
        $this->rootFingerprint = $rootFingerprint;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSecurityLevel(): ?string
    {
        return $this->securityLevel ?? null;
    }
    /**
     * @param string|null $securityLevel
     */
    public function setSecurityLevel(?string $securityLevel): self
    {
        $this->securityLevel = $securityLevel;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSignP256(): ?bool
    {
        return $this->signP256 ?? null;
    }
    /**
     * @param bool|null $signP256
     */
    public function setSignP256(?bool $signP256): self
    {
        $this->signP256 = $signP256;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getVerdict(): ?string
    {
        return $this->verdict ?? null;
    }
    /**
     * @param string|null $verdict
     */
    public function setVerdict(?string $verdict): self
    {
        $this->verdict = $verdict;

        return $this;
    }
}