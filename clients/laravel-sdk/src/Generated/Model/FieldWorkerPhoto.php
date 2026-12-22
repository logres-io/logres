<?php

namespace Logres\Generated\Model;

class FieldWorkerPhoto
{
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * Changes whenever the photo does; 16 hex characters
     *
     * @var string|null
     */
    public ?string $version;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
    /**
     * @return string|null
     */
    public function getVersion(): ?string
    {
        return $this->version ?? null;
    }
    /**
     * @param string|null $version
     */
    public function setVersion(?string $version): self
    {
        $this->version = $version;

        return $this;
    }
}