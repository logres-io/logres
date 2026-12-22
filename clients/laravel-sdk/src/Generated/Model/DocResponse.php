<?php

namespace Logres\Generated\Model;

class DocResponse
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
    public ?string $content;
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
    public function getContent(): ?string
    {
        return $this->content ?? null;
    }
    /**
     * @param string|null $content
     */
    public function setContent(?string $content): self
    {
        $this->content = $content;

        return $this;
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