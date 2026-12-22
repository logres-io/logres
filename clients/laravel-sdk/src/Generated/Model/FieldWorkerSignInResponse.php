<?php

namespace Logres\Generated\Model;

class FieldWorkerSignInResponse
{
    /**
     * @var string|null
     */
    public ?string $actorId;
    /**
     * @var string|null
     */
    public ?string $appCode;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $attemptedAt;
    /**
     * @var string|null
     */
    public ?string $authMethod;
    /**
     * @var string|null
     */
    public ?string $deviceId;
    /**
     * @var string|null
     */
    public ?string $failureReason;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $ipAddress;
    /**
     * @var string|null
     */
    public ?string $outcome;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getActorId(): ?string
    {
        return $this->actorId ?? null;
    }
    /**
     * @param string|null $actorId
     */
    public function setActorId(?string $actorId): self
    {
        $this->actorId = $actorId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAppCode(): ?string
    {
        return $this->appCode ?? null;
    }
    /**
     * @param string|null $appCode
     */
    public function setAppCode(?string $appCode): self
    {
        $this->appCode = $appCode;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getAttemptedAt(): ?\DateTime
    {
        return $this->attemptedAt ?? null;
    }
    /**
     * @param \DateTime|null $attemptedAt
     */
    public function setAttemptedAt(?\DateTime $attemptedAt): self
    {
        $this->attemptedAt = $attemptedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAuthMethod(): ?string
    {
        return $this->authMethod ?? null;
    }
    /**
     * @param string|null $authMethod
     */
    public function setAuthMethod(?string $authMethod): self
    {
        $this->authMethod = $authMethod;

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
    public function getFailureReason(): ?string
    {
        return $this->failureReason ?? null;
    }
    /**
     * @param string|null $failureReason
     */
    public function setFailureReason(?string $failureReason): self
    {
        $this->failureReason = $failureReason;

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
    public function getIpAddress(): ?string
    {
        return $this->ipAddress ?? null;
    }
    /**
     * @param string|null $ipAddress
     */
    public function setIpAddress(?string $ipAddress): self
    {
        $this->ipAddress = $ipAddress;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOutcome(): ?string
    {
        return $this->outcome ?? null;
    }
    /**
     * @param string|null $outcome
     */
    public function setOutcome(?string $outcome): self
    {
        $this->outcome = $outcome;

        return $this;
    }
}