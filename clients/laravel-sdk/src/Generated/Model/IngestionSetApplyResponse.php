<?php

namespace Logres\Generated\Model;

class IngestionSetApplyResponse
{
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $appliedAt;
    /**
     * @var string|null
     */
    public ?string $appliedBy;
    /**
     * @var list<SetChange>|null
     */
    public ?array $changes;
    /**
     * How many files they were read from
     *
     * @var int|null
     */
    public ?int $files;
    /**
     * The earlier apply it applied again
     *
     * @var string|null
     */
    public ?string $goingBackTo;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * How many items it was given
     *
     * @var int|null
     */
    public ?int $items;
    /**
     * @var string|null
     */
    public ?string $set;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return \DateTime|null
     */
    public function getAppliedAt(): ?\DateTime
    {
        return $this->appliedAt ?? null;
    }
    /**
     * @param \DateTime|null $appliedAt
     */
    public function setAppliedAt(?\DateTime $appliedAt): self
    {
        $this->appliedAt = $appliedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAppliedBy(): ?string
    {
        return $this->appliedBy ?? null;
    }
    /**
     * @param string|null $appliedBy
     */
    public function setAppliedBy(?string $appliedBy): self
    {
        $this->appliedBy = $appliedBy;

        return $this;
    }
    /**
     * @return list<SetChange>|null
     */
    public function getChanges(): ?array
    {
        return $this->changes ?? null;
    }
    /**
     * @param list<SetChange>|null $changes
     */
    public function setChanges(?array $changes): self
    {
        $this->changes = $changes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getFiles(): ?int
    {
        return $this->files ?? null;
    }
    /**
     * @param int|null $files
     */
    public function setFiles(?int $files): self
    {
        $this->files = $files;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getGoingBackTo(): ?string
    {
        return $this->goingBackTo ?? null;
    }
    /**
     * @param string|null $goingBackTo
     */
    public function setGoingBackTo(?string $goingBackTo): self
    {
        $this->goingBackTo = $goingBackTo;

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
     * @return int|null
     */
    public function getItems(): ?int
    {
        return $this->items ?? null;
    }
    /**
     * @param int|null $items
     */
    public function setItems(?int $items): self
    {
        $this->items = $items;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSet(): ?string
    {
        return $this->set ?? null;
    }
    /**
     * @param string|null $set
     */
    public function setSet(?string $set): self
    {
        $this->set = $set;

        return $this;
    }
}