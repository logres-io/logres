<?php

namespace Logres\Generated\Model;

class FunctionResponse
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
    public ?string $address;
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $createdBy;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var LimitsDTO|null
     */
    public ?LimitsDTO $limits;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $pool;
    /**
     * @var string|null
     */
    public ?string $serviceAccountCode;
    /**
     * @var string|null
     */
    public ?string $serviceAccountId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var bool|null
     */
    public ?bool $warm;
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
    public function getAddress(): ?string
    {
        return $this->address ?? null;
    }
    /**
     * @param string|null $address
     */
    public function setAddress(?string $address): self
    {
        $this->address = $address;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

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
    public function getCreatedBy(): ?string
    {
        return $this->createdBy ?? null;
    }
    /**
     * @param string|null $createdBy
     */
    public function setCreatedBy(?string $createdBy): self
    {
        $this->createdBy = $createdBy;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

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
     * @return LimitsDTO|null
     */
    public function getLimits(): ?\Logres\Generated\Model\LimitsDTO
    {
        return $this->limits ?? null;
    }
    /**
     * @param LimitsDTO|null $limits
     */
    public function setLimits(?\Logres\Generated\Model\LimitsDTO $limits): self
    {
        $this->limits = $limits;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPool(): ?string
    {
        return $this->pool ?? null;
    }
    /**
     * @param string|null $pool
     */
    public function setPool(?string $pool): self
    {
        $this->pool = $pool;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getServiceAccountCode(): ?string
    {
        return $this->serviceAccountCode ?? null;
    }
    /**
     * @param string|null $serviceAccountCode
     */
    public function setServiceAccountCode(?string $serviceAccountCode): self
    {
        $this->serviceAccountCode = $serviceAccountCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getServiceAccountId(): ?string
    {
        return $this->serviceAccountId ?? null;
    }
    /**
     * @param string|null $serviceAccountId
     */
    public function setServiceAccountId(?string $serviceAccountId): self
    {
        $this->serviceAccountId = $serviceAccountId;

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
     * @return bool|null
     */
    public function getWarm(): ?bool
    {
        return $this->warm ?? null;
    }
    /**
     * @param bool|null $warm
     */
    public function setWarm(?bool $warm): self
    {
        $this->warm = $warm;

        return $this;
    }
}