<?php

namespace Logres\Generated\Model;

class FieldPolicyOverrideSummary
{
    /**
     * @var string|null
     */
    public ?string $appCode;
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * @var FieldPolicyOverrideValues|null
     */
    public ?FieldPolicyOverrideValues $overrides;
    /**
     * Members it overrides that do not apply: locked by the client, or the application is not active and enabled for the client
     *
     * @var list<string>|null
     */
    public ?array $overruled;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var string|null
     */
    public ?string $updatedBy;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
     * @return FieldPolicyOverrideValues|null
     */
    public function getOverrides(): ?\Logres\Generated\Model\FieldPolicyOverrideValues
    {
        return $this->overrides ?? null;
    }
    /**
     * @param FieldPolicyOverrideValues|null $overrides
     */
    public function setOverrides(?\Logres\Generated\Model\FieldPolicyOverrideValues $overrides): self
    {
        $this->overrides = $overrides;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getOverruled(): ?array
    {
        return $this->overruled ?? null;
    }
    /**
     * @param list<string>|null $overruled
     */
    public function setOverruled(?array $overruled): self
    {
        $this->overruled = $overruled;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt ?? null;
    }
    /**
     * @param \DateTime|null $updatedAt
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUpdatedBy(): ?string
    {
        return $this->updatedBy ?? null;
    }
    /**
     * @param string|null $updatedBy
     */
    public function setUpdatedBy(?string $updatedBy): self
    {
        $this->updatedBy = $updatedBy;

        return $this;
    }
}