<?php

namespace Logres\Generated\Model;

class FieldSignInCodeResponse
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
    public ?string $code;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $expiresAt;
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
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt ?? null;
    }
    /**
     * @param \DateTime|null $expiresAt
     */
    public function setExpiresAt(?\DateTime $expiresAt): self
    {
        $this->expiresAt = $expiresAt;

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