<?php

namespace Logres\Generated\Model;

class ServiceAccountRolesAssignedResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<string>|null
     */
    public ?array $addedRoles;
    /**
     * @var list<string>|null
     */
    public ?array $removedRoles;
    /**
     * @var list<RoleAssignmentDTO>|null
     */
    public ?array $roles;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getDollarSchema(): ?string
    {
        return $this->dollarSchema ?? null;
    }
    /**
     * @param string|null $dollarSchema
     */
    public function setDollarSchema(?string $dollarSchema): self
    {
        $this->dollarSchema = $dollarSchema;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getAddedRoles(): ?array
    {
        return $this->addedRoles ?? null;
    }
    /**
     * @param list<string>|null $addedRoles
     */
    public function setAddedRoles(?array $addedRoles): self
    {
        $this->addedRoles = $addedRoles;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getRemovedRoles(): ?array
    {
        return $this->removedRoles ?? null;
    }
    /**
     * @param list<string>|null $removedRoles
     */
    public function setRemovedRoles(?array $removedRoles): self
    {
        $this->removedRoles = $removedRoles;

        return $this;
    }
    /**
     * @return list<RoleAssignmentDTO>|null
     */
    public function getRoles(): ?array
    {
        return $this->roles ?? null;
    }
    /**
     * @param list<RoleAssignmentDTO>|null $roles
     */
    public function setRoles(?array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }
}