<?php

namespace Logres\Generated\Model;

class ClientResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $identifier;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var list<NoteResponse>|null
     */
    public ?array $notes;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $statusChangedAt;
    /**
     * @var string|null
     */
    public ?string $statusReason;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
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
    public function getIdentifier(): ?string
    {
        return $this->identifier ?? null;
    }
    /**
     * @param string|null $identifier
     */
    public function setIdentifier(?string $identifier): self
    {
        $this->identifier = $identifier;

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
     * @return list<NoteResponse>|null
     */
    public function getNotes(): ?array
    {
        return $this->notes ?? null;
    }
    /**
     * @param list<NoteResponse>|null $notes
     */
    public function setNotes(?array $notes): self
    {
        $this->notes = $notes;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }
    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getStatusChangedAt(): ?\DateTime
    {
        return $this->statusChangedAt ?? null;
    }
    /**
     * @param \DateTime|null $statusChangedAt
     */
    public function setStatusChangedAt(?\DateTime $statusChangedAt): self
    {
        $this->statusChangedAt = $statusChangedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatusReason(): ?string
    {
        return $this->statusReason ?? null;
    }
    /**
     * @param string|null $statusReason
     */
    public function setStatusReason(?string $statusReason): self
    {
        $this->statusReason = $statusReason;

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
}