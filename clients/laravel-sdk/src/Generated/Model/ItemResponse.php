<?php

namespace Logres\Generated\Model;

class ItemResponse
{
    /**
     * @var int|null
     */
    public ?int $attempts;
    /**
     * client-id, client-secret, auth-token or signing-secret
     *
     * @var string|null
     */
    public ?string $credential;
    /**
     * @var string|null
     */
    public ?string $lastError;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $nextAttemptAt;
    /**
     * The full parameter name
     *
     * @var string|null
     */
    public ?string $path;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $publishedAt;
    /**
     * The secret reference a function or ingestion uses to read it back
     *
     * @var string|null
     */
    public ?string $reference;
    /**
     * @var string|null
     */
    public ?string $state;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getAttempts(): ?int
    {
        return $this->attempts ?? null;
    }
    /**
     * @param int|null $attempts
     */
    public function setAttempts(?int $attempts): self
    {
        $this->attempts = $attempts;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCredential(): ?string
    {
        return $this->credential ?? null;
    }
    /**
     * @param string|null $credential
     */
    public function setCredential(?string $credential): self
    {
        $this->credential = $credential;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLastError(): ?string
    {
        return $this->lastError ?? null;
    }
    /**
     * @param string|null $lastError
     */
    public function setLastError(?string $lastError): self
    {
        $this->lastError = $lastError;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getNextAttemptAt(): ?\DateTime
    {
        return $this->nextAttemptAt ?? null;
    }
    /**
     * @param \DateTime|null $nextAttemptAt
     */
    public function setNextAttemptAt(?\DateTime $nextAttemptAt): self
    {
        $this->nextAttemptAt = $nextAttemptAt;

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
    /**
     * @return \DateTime|null
     */
    public function getPublishedAt(): ?\DateTime
    {
        return $this->publishedAt ?? null;
    }
    /**
     * @param \DateTime|null $publishedAt
     */
    public function setPublishedAt(?\DateTime $publishedAt): self
    {
        $this->publishedAt = $publishedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->reference ?? null;
    }
    /**
     * @param string|null $reference
     */
    public function setReference(?string $reference): self
    {
        $this->reference = $reference;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getState(): ?string
    {
        return $this->state ?? null;
    }
    /**
     * @param string|null $state
     */
    public function setState(?string $state): self
    {
        $this->state = $state;

        return $this;
    }
}