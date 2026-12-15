<?php

namespace FlowCatalyst\Generated\Model;

class FieldSharedWorkerAppResponse
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    protected $dollarSchema;
    /**
     * @var string|null
     */
    protected $appCode;
    /**
     * @var string|null
     */
    protected $appName;
    /**
     * @var string|null
     */
    protected $applicationId;
    /**
     * @var string|null
     */
    protected $clientId;
    /**
     * @var string|null
     */
    protected $decisionRef;
    /**
     * @var \DateTime|null
     */
    protected $enabledAt;
    /**
     * @var string|null
     */
    protected $enabledBy;
    /**
     * @var string|null
     */
    protected $reason;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @return string|null
     */
    public function getDollarSchema(): ?string
    {
        return $this->dollarSchema;
    }
    /**
     * A URL to the JSON Schema for this object.
     *
     * @param string|null $dollarSchema
     *
     * @return self
     */
    public function setDollarSchema(?string $dollarSchema): self
    {
        $this->initialized['dollarSchema'] = true;
        $this->dollarSchema = $dollarSchema;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getAppCode(): ?string
    {
        return $this->appCode;
    }
    /**
     * @param string|null $appCode
     *
     * @return self
     */
    public function setAppCode(?string $appCode): self
    {
        $this->initialized['appCode'] = true;
        $this->appCode = $appCode;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getAppName(): ?string
    {
        return $this->appName;
    }
    /**
     * @param string|null $appName
     *
     * @return self
     */
    public function setAppName(?string $appName): self
    {
        $this->initialized['appName'] = true;
        $this->appName = $appName;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationId(): ?string
    {
        return $this->applicationId;
    }
    /**
     * @param string|null $applicationId
     *
     * @return self
     */
    public function setApplicationId(?string $applicationId): self
    {
        $this->initialized['applicationId'] = true;
        $this->applicationId = $applicationId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId;
    }
    /**
     * @param string|null $clientId
     *
     * @return self
     */
    public function setClientId(?string $clientId): self
    {
        $this->initialized['clientId'] = true;
        $this->clientId = $clientId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getDecisionRef(): ?string
    {
        return $this->decisionRef;
    }
    /**
     * @param string|null $decisionRef
     *
     * @return self
     */
    public function setDecisionRef(?string $decisionRef): self
    {
        $this->initialized['decisionRef'] = true;
        $this->decisionRef = $decisionRef;
        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getEnabledAt(): ?\DateTime
    {
        return $this->enabledAt;
    }
    /**
     * @param \DateTime|null $enabledAt
     *
     * @return self
     */
    public function setEnabledAt(?\DateTime $enabledAt): self
    {
        $this->initialized['enabledAt'] = true;
        $this->enabledAt = $enabledAt;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getEnabledBy(): ?string
    {
        return $this->enabledBy;
    }
    /**
     * @param string|null $enabledBy
     *
     * @return self
     */
    public function setEnabledBy(?string $enabledBy): self
    {
        $this->initialized['enabledBy'] = true;
        $this->enabledBy = $enabledBy;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * @param string|null $reason
     *
     * @return self
     */
    public function setReason(?string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
}