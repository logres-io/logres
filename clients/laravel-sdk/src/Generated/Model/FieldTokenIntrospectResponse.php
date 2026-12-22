<?php

namespace Logres\Generated\Model;

class FieldTokenIntrospectResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var FieldTokenActor|null
     */
    public ?FieldTokenActor $act;
    /**
     * @var bool|null
     */
    public ?bool $active;
    /**
     * @var list<string>|null
     */
    public ?array $amr;
    /**
     * @var string|null
     */
    public ?string $appCode;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $authTime;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $deviceId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $exp;
    /**
     * @var string|null
     */
    public ?string $linkedPrincipalId;
    /**
     * @var bool|null
     */
    public ?bool $shared;
    /**
     * @var string|null
     */
    public ?string $sub;
    /**
     * @var bool|null
     */
    public ?bool $test;
    /**
     * @var string|null
     */
    public ?string $workerCode;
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
     * @return FieldTokenActor|null
     */
    public function getAct(): ?\Logres\Generated\Model\FieldTokenActor
    {
        return $this->act ?? null;
    }
    /**
     * @param FieldTokenActor|null $act
     */
    public function setAct(?\Logres\Generated\Model\FieldTokenActor $act): self
    {
        $this->act = $act;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getActive(): ?bool
    {
        return $this->active ?? null;
    }
    /**
     * @param bool|null $active
     */
    public function setActive(?bool $active): self
    {
        $this->active = $active;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getAmr(): ?array
    {
        return $this->amr ?? null;
    }
    /**
     * @param list<string>|null $amr
     */
    public function setAmr(?array $amr): self
    {
        $this->amr = $amr;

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
    public function getAuthTime(): ?\DateTime
    {
        return $this->authTime ?? null;
    }
    /**
     * @param \DateTime|null $authTime
     */
    public function setAuthTime(?\DateTime $authTime): self
    {
        $this->authTime = $authTime;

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
     * @return \DateTime|null
     */
    public function getExp(): ?\DateTime
    {
        return $this->exp ?? null;
    }
    /**
     * @param \DateTime|null $exp
     */
    public function setExp(?\DateTime $exp): self
    {
        $this->exp = $exp;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLinkedPrincipalId(): ?string
    {
        return $this->linkedPrincipalId ?? null;
    }
    /**
     * @param string|null $linkedPrincipalId
     */
    public function setLinkedPrincipalId(?string $linkedPrincipalId): self
    {
        $this->linkedPrincipalId = $linkedPrincipalId;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getShared(): ?bool
    {
        return $this->shared ?? null;
    }
    /**
     * @param bool|null $shared
     */
    public function setShared(?bool $shared): self
    {
        $this->shared = $shared;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSub(): ?string
    {
        return $this->sub ?? null;
    }
    /**
     * @param string|null $sub
     */
    public function setSub(?string $sub): self
    {
        $this->sub = $sub;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getTest(): ?bool
    {
        return $this->test ?? null;
    }
    /**
     * @param bool|null $test
     */
    public function setTest(?bool $test): self
    {
        $this->test = $test;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getWorkerCode(): ?string
    {
        return $this->workerCode ?? null;
    }
    /**
     * @param string|null $workerCode
     */
    public function setWorkerCode(?string $workerCode): self
    {
        $this->workerCode = $workerCode;

        return $this;
    }
}