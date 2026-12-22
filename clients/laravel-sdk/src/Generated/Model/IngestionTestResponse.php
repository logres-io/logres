<?php

namespace Logres\Generated\Model;

class IngestionTestResponse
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
    public ?\DateTime $completedAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * The start of the answer, only for an ingestion that keeps failed payloads
     *
     * @var string|null
     */
    public ?string $excerpt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $expiresAt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $ingestionId;
    /**
     * @var string|null
     */
    public ?string $kind;
    /**
     * Set while no live runtime carries the kind: the test waits, nothing has failed
     *
     * @var string|null
     */
    public ?string $notice;
    /**
     * @var string|null
     */
    public ?string $outcome;
    /**
     * How many records the split makes of the answer, when it answered
     *
     * @var int|null
     */
    public ?int $records;
    /**
     * @var string|null
     */
    public ?string $runtimeId;
    /**
     * PENDING until a runtime takes it, RUNNING while it tries, DONE with its result, EXPIRED when none answered in time
     *
     * @var string|null
     */
    public ?string $status;
    /**
     * What the runtime did, step by step, for a person
     *
     * @var list<string>|null
     */
    public ?array $steps;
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
    public function getCompletedAt(): ?\DateTime
    {
        return $this->completedAt ?? null;
    }
    /**
     * @param \DateTime|null $completedAt
     */
    public function setCompletedAt(?\DateTime $completedAt): self
    {
        $this->completedAt = $completedAt;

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
    public function getIngestionId(): ?string
    {
        return $this->ingestionId ?? null;
    }
    /**
     * @param string|null $ingestionId
     */
    public function setIngestionId(?string $ingestionId): self
    {
        $this->ingestionId = $ingestionId;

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
    public function getNotice(): ?string
    {
        return $this->notice ?? null;
    }
    /**
     * @param string|null $notice
     */
    public function setNotice(?string $notice): self
    {
        $this->notice = $notice;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOutcome(): ?string
    {
        return $this->outcome ?? null;
    }
    /**
     * @param string|null $outcome
     */
    public function setOutcome(?string $outcome): self
    {
        $this->outcome = $outcome;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRecords(): ?int
    {
        return $this->records ?? null;
    }
    /**
     * @param int|null $records
     */
    public function setRecords(?int $records): self
    {
        $this->records = $records;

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
     * @return list<string>|null
     */
    public function getSteps(): ?array
    {
        return $this->steps ?? null;
    }
    /**
     * @param list<string>|null $steps
     */
    public function setSteps(?array $steps): self
    {
        $this->steps = $steps;

        return $this;
    }
}