<?php

namespace Logres\Generated\Model;

class IngestionConfigStatus
{
    /**
     * The entry's key; absent while the settings are inline
     *
     * @var string|null
     */
    public ?string $key;
    /**
     * Why the entry is INVALID
     *
     * @var list<FieldError>|null
     */
    public ?array $problems;
    /**
     * @var string|null
     */
    public ?string $status;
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
    public function getKey(): ?string
    {
        return $this->key ?? null;
    }
    /**
     * @param string|null $key
     */
    public function setKey(?string $key): self
    {
        $this->key = $key;

        return $this;
    }
    /**
     * @return list<FieldError>|null
     */
    public function getProblems(): ?array
    {
        return $this->problems ?? null;
    }
    /**
     * @param list<FieldError>|null $problems
     */
    public function setProblems(?array $problems): self
    {
        $this->problems = $problems;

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