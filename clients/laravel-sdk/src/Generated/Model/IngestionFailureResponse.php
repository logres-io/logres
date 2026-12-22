<?php

namespace Logres\Generated\Model;

class IngestionFailureResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var int|null
     */
    public ?int $afterRecords;
    /**
     * payload: a record or payload the runtime could not take. rejected: a notice, the platform refused the runtime's jobs permanently
     *
     * @var string|null
     */
    public ?string $category;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $dismissedAt;
    /**
     * The principal who dismissed it
     *
     * @var string|null
     */
    public ?string $dismissedBy;
    /**
     * The start of the payload, only for an ingestion that keeps failed payloads
     *
     * @var string|null
     */
    public ?string $excerpt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $kind;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $occurredAt;
    /**
     * @var string|null
     */
    public ?string $runtimeId;
    /**
     * @var int|null
     */
    public ?int $version;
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
     * @return int|null
     */
    public function getAfterRecords(): ?int
    {
        return $this->afterRecords ?? null;
    }
    /**
     * @param int|null $afterRecords
     */
    public function setAfterRecords(?int $afterRecords): self
    {
        $this->afterRecords = $afterRecords;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCategory(): ?string
    {
        return $this->category ?? null;
    }
    /**
     * @param string|null $category
     */
    public function setCategory(?string $category): self
    {
        $this->category = $category;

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
     * @return \DateTime|null
     */
    public function getDismissedAt(): ?\DateTime
    {
        return $this->dismissedAt ?? null;
    }
    /**
     * @param \DateTime|null $dismissedAt
     */
    public function setDismissedAt(?\DateTime $dismissedAt): self
    {
        $this->dismissedAt = $dismissedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDismissedBy(): ?string
    {
        return $this->dismissedBy ?? null;
    }
    /**
     * @param string|null $dismissedBy
     */
    public function setDismissedBy(?string $dismissedBy): self
    {
        $this->dismissedBy = $dismissedBy;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getExcerpt(): ?string
    {
        return $this->excerpt ?? null;
    }
    /**
     * @param string|null $excerpt
     */
    public function setExcerpt(?string $excerpt): self
    {
        $this->excerpt = $excerpt;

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
    public function getKind(): ?string
    {
        return $this->kind ?? null;
    }
    /**
     * @param string|null $kind
     */
    public function setKind(?string $kind): self
    {
        $this->kind = $kind;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message ?? null;
    }
    /**
     * @param string|null $message
     */
    public function setMessage(?string $message): self
    {
        $this->message = $message;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getOccurredAt(): ?\DateTime
    {
        return $this->occurredAt ?? null;
    }
    /**
     * @param \DateTime|null $occurredAt
     */
    public function setOccurredAt(?\DateTime $occurredAt): self
    {
        $this->occurredAt = $occurredAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntimeId(): ?string
    {
        return $this->runtimeId ?? null;
    }
    /**
     * @param string|null $runtimeId
     */
    public function setRuntimeId(?string $runtimeId): self
    {
        $this->runtimeId = $runtimeId;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version ?? null;
    }
    /**
     * @param int|null $version
     */
    public function setVersion(?int $version): self
    {
        $this->version = $version;

        return $this;
    }
}