<?php

namespace Logres\Generated\Model;

class IdpRoleMappingResponse
{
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
    public ?string $idpRoleName;
    /**
     * @var string|null
     */
    public ?string $idpType;
    /**
     * @var string|null
     */
    public ?string $platformRoleName;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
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
    public function getIdpRoleName(): ?string
    {
        return $this->idpRoleName ?? null;
    }
    /**
     * @param string|null $idpRoleName
     */
    public function setIdpRoleName(?string $idpRoleName): self
    {
        $this->idpRoleName = $idpRoleName;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIdpType(): ?string
    {
        return $this->idpType ?? null;
    }
    /**
     * @param string|null $idpType
     */
    public function setIdpType(?string $idpType): self
    {
        $this->idpType = $idpType;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPlatformRoleName(): ?string
    {
        return $this->platformRoleName ?? null;
    }
    /**
     * @param string|null $platformRoleName
     */
    public function setPlatformRoleName(?string $platformRoleName): self
    {
        $this->platformRoleName = $platformRoleName;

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