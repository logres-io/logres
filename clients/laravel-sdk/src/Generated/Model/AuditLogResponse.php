<?php

namespace Logres\Generated\Model;

class AuditLogResponse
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
    public ?string $applicationId;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $entityId;
    /**
     * @var string|null
     */
    public ?string $entityType;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $operation;
    /**
     * @var string|null
     */
    public ?string $operationJson;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $performedAt;
    /**
     * @var string|null
     */
    public ?string $principalId;
    /**
     * @var string|null
     */
    public ?string $principalName;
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
    public function getEntityId(): ?string
    {
        return $this->entityId ?? null;
    }
    /**
     * @param string|null $entityId
     */
    public function setEntityId(?string $entityId): self
    {
        $this->entityId = $entityId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEntityType(): ?string
    {
        return $this->entityType ?? null;
    }
    /**
     * @param string|null $entityType
     */
    public function setEntityType(?string $entityType): self
    {
        $this->entityType = $entityType;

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
    public function getOperation(): ?string
    {
        return $this->operation ?? null;
    }
    /**
     * @param string|null $operation
     */
    public function setOperation(?string $operation): self
    {
        $this->operation = $operation;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOperationJson(): ?string
    {
        return $this->operationJson ?? null;
    }
    /**
     * @param string|null $operationJson
     */
    public function setOperationJson(?string $operationJson): self
    {
        $this->operationJson = $operationJson;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getPerformedAt(): ?\DateTime
    {
        return $this->performedAt ?? null;
    }
    /**
     * @param \DateTime|null $performedAt
     */
    public function setPerformedAt(?\DateTime $performedAt): self
    {
        $this->performedAt = $performedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPrincipalId(): ?string
    {
        return $this->principalId ?? null;
    }
    /**
     * @param string|null $principalId
     */
    public function setPrincipalId(?string $principalId): self
    {
        $this->principalId = $principalId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPrincipalName(): ?string
    {
        return $this->principalName ?? null;
    }
    /**
     * @param string|null $principalName
     */
    public function setPrincipalName(?string $principalName): self
    {
        $this->principalName = $principalName;

        return $this;
    }
}