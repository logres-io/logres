<?php

namespace Logres\Generated\Model;

class PrincipalRoleListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<PrincipalRoleAssignmentDTO>|null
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
     * @return list<PrincipalRoleAssignmentDTO>|null
     */
    public function getRoles(): ?array
    {
        return $this->roles ?? null;
    }
    /**
     * @param list<PrincipalRoleAssignmentDTO>|null $roles
     */
    public function setRoles(?array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }
}