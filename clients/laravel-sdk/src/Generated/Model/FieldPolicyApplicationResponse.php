<?php

namespace Logres\Generated\Model;

class FieldPolicyApplicationResponse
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
    public ?string $applicationId;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var FieldPolicyResponse|null
     */
    public ?FieldPolicyResponse $effective;
    /**
     * @var FieldPolicyMembers|null
     */
    public ?FieldPolicyMembers $members;
    /**
     * When the override last changed; absent when the application has none
     *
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
     * @return FieldPolicyResponse|null
     */
    public function getEffective(): ?\Logres\Generated\Model\FieldPolicyResponse
    {
        return $this->effective ?? null;
    }
    /**
     * @param FieldPolicyResponse|null $effective
     */
    public function setEffective(?\Logres\Generated\Model\FieldPolicyResponse $effective): self
    {
        $this->effective = $effective;

        return $this;
    }
    /**
     * @return FieldPolicyMembers|null
     */
    public function getMembers(): ?\Logres\Generated\Model\FieldPolicyMembers
    {
        return $this->members ?? null;
    }
    /**
     * @param FieldPolicyMembers|null $members
     */
    public function setMembers(?\Logres\Generated\Model\FieldPolicyMembers $members): self
    {
        $this->members = $members;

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