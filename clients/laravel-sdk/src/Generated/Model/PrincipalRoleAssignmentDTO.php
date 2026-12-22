<?php

namespace Logres\Generated\Model;

class PrincipalRoleAssignmentDTO
{
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $assignedAt;
    /**
     * @var string|null
     */
    public ?string $assignmentSource;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $roleName;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return \DateTime|null
     */
    public function getAssignedAt(): ?\DateTime
    {
        return $this->assignedAt ?? null;
    }
    /**
     * @param \DateTime|null $assignedAt
     */
    public function setAssignedAt(?\DateTime $assignedAt): self
    {
        $this->assignedAt = $assignedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAssignmentSource(): ?string
    {
        return $this->assignmentSource ?? null;
    }
    /**
     * @param string|null $assignmentSource
     */
    public function setAssignmentSource(?string $assignmentSource): self
    {
        $this->assignmentSource = $assignmentSource;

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
    public function getRoleName(): ?string
    {
        return $this->roleName ?? null;
    }
    /**
     * @param string|null $roleName
     */
    public function setRoleName(?string $roleName): self
    {
        $this->roleName = $roleName;

        return $this;
    }
}