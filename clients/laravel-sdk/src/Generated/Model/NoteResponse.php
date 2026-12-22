<?php

namespace Logres\Generated\Model;

class NoteResponse
{
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $addedAt;
    /**
     * @var string|null
     */
    public ?string $addedBy;
    /**
     * @var string|null
     */
    public ?string $category;
    /**
     * @var string|null
     */
    public ?string $text;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return \DateTime|null
     */
    public function getAddedAt(): ?\DateTime
    {
        return $this->addedAt ?? null;
    }
    /**
     * @param \DateTime|null $addedAt
     */
    public function setAddedAt(?\DateTime $addedAt): self
    {
        $this->addedAt = $addedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAddedBy(): ?string
    {
        return $this->addedBy ?? null;
    }
    /**
     * @param string|null $addedBy
     */
    public function setAddedBy(?string $addedBy): self
    {
        $this->addedBy = $addedBy;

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
     * @return string|null
     */
    public function getText(): ?string
    {
        return $this->text ?? null;
    }
    /**
     * @param string|null $text
     */
    public function setText(?string $text): self
    {
        $this->text = $text;

        return $this;
    }
}