<?php

namespace Logres\Generated\Model;

class RoleAssignmentDTO
{
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $assignedAt;
    /**
     * @var string|null
     */
    public ?string $assignedBy;
    /**
     * @var string|null
     */
    public ?string $assignmentSource;
    /**
     * @var string|null
     */
    public ?string $clientId;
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
    public function getAssignedBy(): ?string
    {
        return $this->assignedBy ?? null;
    }
    /**
     * @param string|null $assignedBy
     */
    public function setAssignedBy(?string $assignedBy): self
    {
        $this->assignedBy = $assignedBy;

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
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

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