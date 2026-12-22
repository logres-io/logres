<?php

namespace Logres\Generated\Model;

class FieldUnlockKeyResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var FieldUnlockKeyAttestation|null
     */
    public ?FieldUnlockKeyAttestation $attestation;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $deviceId;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastUsedAt;
    /**
     * Sessions this key signed in that are still live; revoking the key (also a revoked one) ends them
     *
     * @var int|null
     */
    public ?int $liveSessions;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $pinRequiredBy;
    /**
     * The last time the worker proved their PIN on the device
     *
     * @var \DateTime|null
     */
    public ?\DateTime $pinVerifiedAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $revokedAt;
    /**
     * @var string|null
     */
    public ?string $revokedBy;
    /**
     * @var string|null
     */
    public ?string $revokedReason;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var string|null
     */
    public ?string $workerId;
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
     * @return FieldUnlockKeyAttestation|null
     */
    public function getAttestation(): ?\Logres\Generated\Model\FieldUnlockKeyAttestation
    {
        return $this->attestation ?? null;
    }
    /**
     * @param FieldUnlockKeyAttestation|null $attestation
     */
    public function setAttestation(?\Logres\Generated\Model\FieldUnlockKeyAttestation $attestation): self
    {
        $this->attestation = $attestation;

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
    public function getDeviceId(): ?string
    {
        return $this->deviceId ?? null;
    }
    /**
     * @param string|null $deviceId
     */
    public function setDeviceId(?string $deviceId): self
    {
        $this->deviceId = $deviceId;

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
     * @return \DateTime|null
     */
    public function getLastUsedAt(): ?\DateTime
    {
        return $this->lastUsedAt ?? null;
    }
    /**
     * @param \DateTime|null $lastUsedAt
     */
    public function setLastUsedAt(?\DateTime $lastUsedAt): self
    {
        $this->lastUsedAt = $lastUsedAt;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getLiveSessions(): ?int
    {
        return $this->liveSessions ?? null;
    }
    /**
     * @param int|null $liveSessions
     */
    public function setLiveSessions(?int $liveSessions): self
    {
        $this->liveSessions = $liveSessions;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getPinRequiredBy(): ?\DateTime
    {
        return $this->pinRequiredBy ?? null;
    }
    /**
     * @param \DateTime|null $pinRequiredBy
     */
    public function setPinRequiredBy(?\DateTime $pinRequiredBy): self
    {
        $this->pinRequiredBy = $pinRequiredBy;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getPinVerifiedAt(): ?\DateTime
    {
        return $this->pinVerifiedAt ?? null;
    }
    /**
     * @param \DateTime|null $pinVerifiedAt
     */
    public function setPinVerifiedAt(?\DateTime $pinVerifiedAt): self
    {
        $this->pinVerifiedAt = $pinVerifiedAt;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getRevokedAt(): ?\DateTime
    {
        return $this->revokedAt ?? null;
    }
    /**
     * @param \DateTime|null $revokedAt
     */
    public function setRevokedAt(?\DateTime $revokedAt): self
    {
        $this->revokedAt = $revokedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRevokedBy(): ?string
    {
        return $this->revokedBy ?? null;
    }
    /**
     * @param string|null $revokedBy
     */
    public function setRevokedBy(?string $revokedBy): self
    {
        $this->revokedBy = $revokedBy;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRevokedReason(): ?string
    {
        return $this->revokedReason ?? null;
    }
    /**
     * @param string|null $revokedReason
     */
    public function setRevokedReason(?string $revokedReason): self
    {
        $this->revokedReason = $revokedReason;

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
     * @return string|null
     */
    public function getWorkerId(): ?string
    {
        return $this->workerId ?? null;
    }
    /**
     * @param string|null $workerId
     */
    public function setWorkerId(?string $workerId): self
    {
        $this->workerId = $workerId;

        return $this;
    }
}