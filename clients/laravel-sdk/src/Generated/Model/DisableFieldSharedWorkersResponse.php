<?php

namespace FlowCatalyst\Generated\Model;

class DisableFieldSharedWorkersResponse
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
    protected $applicationId;
    /**
     * @var string|null
     */
    protected $clientId;
    /**
     * @var int|null
     */
    protected $revokedSessions;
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
     * @return int|null
     */
    public function getRevokedSessions(): ?int
    {
        return $this->revokedSessions;
    }
    /**
     * @param int|null $revokedSessions
     *
     * @return self
     */
    public function setRevokedSessions(?int $revokedSessions): self
    {
        $this->initialized['revokedSessions'] = true;
        $this->revokedSessions = $revokedSessions;
        return $this;
    }
}