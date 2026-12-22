<?php

namespace Logres\Generated\Model;

class FieldDeviceResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var int|null
     */
    public ?int $activeSessions;
    /**
     * @var list<FieldAppRef>|null
     */
    public ?array $apps;
    /**
     * @var string|null
     */
    public ?string $assignedWorkerId;
    /**
     * @var string|null
     */
    public ?string $attestationLevel;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $enrolledAt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * RFC 7638 thumbprint of the device key
     *
     * @var string|null
     */
    public ?string $jkt;
    /**
     * @var string|null
     */
    public ?string $label;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastSeenAt;
    /**
     * @var string|null
     */
    public ?string $mode;
    /**
     * @var string|null
     */
    public ?string $model;
    /**
     * @var string|null
     */
    public ?string $platform;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var FieldUnlockKeyResponse|null
     */
    public ?FieldUnlockKeyResponse $unlockKey;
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
     * @return int|null
     */
    public function getActiveSessions(): ?int
    {
        return $this->activeSessions ?? null;
    }
    /**
     * @param int|null $activeSessions
     */
    public function setActiveSessions(?int $activeSessions): self
    {
        $this->activeSessions = $activeSessions;

        return $this;
    }
    /**
     * @return list<FieldAppRef>|null
     */
    public function getApps(): ?array
    {
        return $this->apps ?? null;
    }
    /**
     * @param list<FieldAppRef>|null $apps
     */
    public function setApps(?array $apps): self
    {
        $this->apps = $apps;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAssignedWorkerId(): ?string
    {
        return $this->assignedWorkerId ?? null;
    }
    /**
     * @param string|null $assignedWorkerId
     */
    public function setAssignedWorkerId(?string $assignedWorkerId): self
    {
        $this->assignedWorkerId = $assignedWorkerId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAttestationLevel(): ?string
    {
        return $this->attestationLevel ?? null;
    }
    /**
     * @param string|null $attestationLevel
     */
    public function setAttestationLevel(?string $attestationLevel): self
    {
        $this->attestationLevel = $attestationLevel;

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
     * @return \DateTime|null
     */
    public function getEnrolledAt(): ?\DateTime
    {
        return $this->enrolledAt ?? null;
    }
    /**
     * @param \DateTime|null $enrolledAt
     */
    public function setEnrolledAt(?\DateTime $enrolledAt): self
    {
        $this->enrolledAt = $enrolledAt;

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
     * @return string|null
     */
    public function getJkt(): ?string
    {
        return $this->jkt ?? null;
    }
    /**
     * @param string|null $jkt
     */
    public function setJkt(?string $jkt): self
    {
        $this->jkt = $jkt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLabel(): ?string
    {
        return $this->label ?? null;
    }
    /**
     * @param string|null $label
     */
    public function setLabel(?string $label): self
    {
        $this->label = $label;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getLastSeenAt(): ?\DateTime
    {
        return $this->lastSeenAt ?? null;
    }
    /**
     * @param \DateTime|null $lastSeenAt
     */
    public function setLastSeenAt(?\DateTime $lastSeenAt): self
    {
        $this->lastSeenAt = $lastSeenAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMode(): ?string
    {
        return $this->mode ?? null;
    }
    /**
     * @param string|null $mode
     */
    public function setMode(?string $mode): self
    {
        $this->mode = $mode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getModel(): ?string
    {
        return $this->model ?? null;
    }
    /**
     * @param string|null $model
     */
    public function setModel(?string $model): self
    {
        $this->model = $model;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPlatform(): ?string
    {
        return $this->platform ?? null;
    }
    /**
     * @param string|null $platform
     */
    public function setPlatform(?string $platform): self
    {
        $this->platform = $platform;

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
     * @return FieldUnlockKeyResponse|null
     */
    public function getUnlockKey(): ?\Logres\Generated\Model\FieldUnlockKeyResponse
    {
        return $this->unlockKey ?? null;
    }
    /**
     * @param FieldUnlockKeyResponse|null $unlockKey
     */
    public function setUnlockKey(?\Logres\Generated\Model\FieldUnlockKeyResponse $unlockKey): self
    {
        $this->unlockKey = $unlockKey;

        return $this;
    }
}