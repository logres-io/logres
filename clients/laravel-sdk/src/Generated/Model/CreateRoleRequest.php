<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateRoleRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Application code (e.g. platform, iam)
     *
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * Whether the role is managed at client scope
     *
     * @var bool|null
     */
    public ?bool $clientManaged;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * Human-readable role name
     *
     * @var string|null
     */
    public ?string $displayName;
    /**
     * Permission codes assigned to the role
     *
     * @var list<string>|null
     */
    public ?array $permissions;
    /**
     * Role name within the application
     *
     * @var string|null
     */
    public ?string $roleName;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'applicationCode' => 'applicationCode', 'clientManaged' => 'clientManaged', 'description' => 'description', 'displayName' => 'displayName', 'permissions' => 'permissions', 'roleName' => 'roleName'];
    }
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
    public function getClientManaged(): ?bool
    {
        return $this->clientManaged ?? null;
    }
    /**
     * @param bool|null $clientManaged
     */
    public function setClientManaged(?bool $clientManaged): self
    {
        $this->clientManaged = $clientManaged;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDisplayName(): ?string
    {
        return $this->displayName ?? null;
    }
    /**
     * @param string|null $displayName
     */
    public function setDisplayName(?string $displayName): self
    {
        $this->displayName = $displayName;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getPermissions(): ?array
    {
        return $this->permissions ?? null;
    }
    /**
     * @param list<string>|null $permissions
     */
    public function setPermissions(?array $permissions): self
    {
        $this->permissions = $permissions;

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