<?php

namespace Logres\Generated\Model;

class FieldSharedWorkerAppResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $appCode;
    /**
     * @var string|null
     */
    public ?string $appName;
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $decisionRef;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $enabledAt;
    /**
     * @var string|null
     */
    public ?string $enabledBy;
    /**
     * @var string|null
     */
    public ?string $reason;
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
     * @return string|null
     */
    public function getAppName(): ?string
    {
        return $this->appName ?? null;
    }
    /**
     * @param string|null $appName
     */
    public function setAppName(?string $appName): self
    {
        $this->appName = $appName;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationId(): ?string
    {
        return $this->applicationId ?? null;
    }
    /**
     * @param string|null $applicationId
     */
    public function setApplicationId(?string $applicationId): self
    {
        $this->applicationId = $applicationId;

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
     * @return string|null
     */
    public function getDecisionRef(): ?string
    {
        return $this->decisionRef ?? null;
    }
    /**
     * @param string|null $decisionRef
     */
    public function setDecisionRef(?string $decisionRef): self
    {
        $this->decisionRef = $decisionRef;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getEnabledAt(): ?\DateTime
    {
        return $this->enabledAt ?? null;
    }
    /**
     * @param \DateTime|null $enabledAt
     */
    public function setEnabledAt(?\DateTime $enabledAt): self
    {
        $this->enabledAt = $enabledAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEnabledBy(): ?string
    {
        return $this->enabledBy ?? null;
    }
    /**
     * @param string|null $enabledBy
     */
    public function setEnabledBy(?string $enabledBy): self
    {
        $this->enabledBy = $enabledBy;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason ?? null;
    }
    /**
     * @param string|null $reason
     */
    public function setReason(?string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }
}