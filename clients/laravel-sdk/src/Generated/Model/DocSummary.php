<?php

namespace Logres\Generated\Model;

class DocSummary
{
    /**
     * @var string|null
     */
    public ?string $slug;
    /**
     * @var string|null
     */
    public ?string $title;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getSlug(): ?string
    {
        return $this->slug ?? null;
    }
    /**
     * @param string|null $slug
     */
    public function setSlug(?string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTitle(): ?string
    {
        return $this->title ?? null;
    }
    /**
     * @param string|null $title
     */
    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }
}