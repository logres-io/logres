<?php

namespace Logres\Generated\Model;

class SetFile
{
    /**
     * @var string|null
     */
    public ?string $content;
    /**
     * @var string|null
     */
    public ?string $path;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
    public function getPath(): ?string
    {
        return $this->path ?? null;
    }
    /**
     * @param string|null $path
     */
    public function setPath(?string $path): self
    {
        $this->path = $path;

        return $this;
    }
}