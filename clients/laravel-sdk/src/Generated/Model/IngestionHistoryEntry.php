<?php

namespace Logres\Generated\Model;

class IngestionHistoryEntry
{
    /**
     * The command the operation ran with
     *
     * @var mixed|null
     */
    public $details;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $operation;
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
     * @return mixed|null
     */
    public function getDetails()
    {
        return $this->details ?? null;
    }
    /**
     * @param mixed|null $details
     */
    public function setDetails($details): self
    {
        $this->details = $details;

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