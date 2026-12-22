<?php

namespace Logres\Generated\Model;

class AccessResponse
{
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var bool|null
     */
    public ?bool $canRead;
    /**
     * @var bool|null
     */
    public ?bool $canWrite;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $roleCode;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getCanRead(): ?bool
    {
        return $this->canRead ?? null;
    }
    /**
     * @param bool|null $canRead
     */
    public function setCanRead(?bool $canRead): self
    {
        $this->canRead = $canRead;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getCanWrite(): ?bool
    {
        return $this->canWrite ?? null;
    }
    /**
     * @param bool|null $canWrite
     */
    public function setCanWrite(?bool $canWrite): self
    {
        $this->canWrite = $canWrite;

        return $this;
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
     * @return string|null
     */
    public function getRoleCode(): ?string
    {
        return $this->roleCode ?? null;
    }
    /**
     * @param string|null $roleCode
     */
    public function setRoleCode(?string $roleCode): self
    {
        $this->roleCode = $roleCode;

        return $this;
    }
}