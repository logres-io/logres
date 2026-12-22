<?php

namespace Logres\Generated\Model;

class SpecVersionResponse
{
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var mixed|null
     */
    public $schema;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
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
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt ?? null;
    }
    /**
     * @param \DateTime|null $createdAt
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getSchema()
    {
        return $this->schema ?? null;
    }
    /**
     * @param mixed|null $schema
     */
    public function setSchema($schema): self
    {
        $this->schema = $schema;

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