<?php

namespace Logres\Generated\Model;

class IngestionSetArchiveResponse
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
    public ?\DateTime $appliedAt;
    /**
     * @var string|null
     */
    public ?string $appliedBy;
    /**
     * @var string|null
     */
    public ?string $applyId;
    /**
     * @var list<SetFile>|null
     */
    public ?array $files;
    /**
     * @var string|null
     */
    public ?string $goingBackTo;
    /**
     * @var list<IngestionSetItem>|null
     */
    public ?array $items;
    /**
     * @var string|null
     */
    public ?string $set;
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
     * @return string|null
     */
    public function getApplyId(): ?string
    {
        return $this->applyId ?? null;
    }
    /**
     * @param string|null $applyId
     */
    public function setApplyId(?string $applyId): self
    {
        $this->applyId = $applyId;

        return $this;
    }
    /**
     * @return list<SetFile>|null
     */
    public function getFiles(): ?array
    {
        return $this->files ?? null;
    }
    /**
     * @param list<SetFile>|null $files
     */
    public function setFiles(?array $files): self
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
     * @return list<IngestionSetItem>|null
     */
    public function getItems(): ?array
    {
        return $this->items ?? null;
    }
    /**
     * @param list<IngestionSetItem>|null $items
     */
    public function setItems(?array $items): self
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