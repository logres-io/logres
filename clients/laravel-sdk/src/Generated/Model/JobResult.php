<?php

namespace Logres\Generated\Model;

class JobResult
{
    /**
     * @var string|null
     */
    public ?string $error;
    /**
     * @var bool|null
     */
    public ?bool $existing;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var int|null
     */
    public ?int $index;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getError(): ?string
    {
        return $this->error ?? null;
    }
    /**
     * @param string|null $error
     */
    public function setError(?string $error): self
    {
        $this->error = $error;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getExisting(): ?bool
    {
        return $this->existing ?? null;
    }
    /**
     * @param bool|null $existing
     */
    public function setExisting(?bool $existing): self
    {
        $this->existing = $existing;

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
    public function getIndex(): ?int
    {
        return $this->index ?? null;
    }
    /**
     * @param int|null $index
     */
    public function setIndex(?int $index): self
    {
        $this->index = $index;

        return $this;
    }
}