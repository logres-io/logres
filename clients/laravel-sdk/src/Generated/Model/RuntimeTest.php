<?php

namespace Logres\Generated\Model;

class RuntimeTest
{
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $expiresAt;
    /**
     * Answer it in the next report under tests
     *
     * @var string|null
     */
    public ?string $id;
    /**
     * @var RuntimeIngestion|null
     */
    public ?RuntimeIngestion $ingestion;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return \DateTime|null
     */
    public function getExpiresAt(): ?\DateTime
    {
        return $this->expiresAt ?? null;
    }
    /**
     * @param \DateTime|null $expiresAt
     */
    public function setExpiresAt(?\DateTime $expiresAt): self
    {
        $this->expiresAt = $expiresAt;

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
     * @return RuntimeIngestion|null
     */
    public function getIngestion(): ?\Logres\Generated\Model\RuntimeIngestion
    {
        return $this->ingestion ?? null;
    }
    /**
     * @param RuntimeIngestion|null $ingestion
     */
    public function setIngestion(?\Logres\Generated\Model\RuntimeIngestion $ingestion): self
    {
        $this->ingestion = $ingestion;

        return $this;
    }
}