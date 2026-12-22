<?php

namespace Logres\Generated\Model;

class PortalAppListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<PortalAppResponse>|null
     */
    public ?array $portalApps;
    /**
     * @var int|null
     */
    public ?int $unassignedUsers;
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
     * @return list<PortalAppResponse>|null
     */
    public function getPortalApps(): ?array
    {
        return $this->portalApps ?? null;
    }
    /**
     * @param list<PortalAppResponse>|null $portalApps
     */
    public function setPortalApps(?array $portalApps): self
    {
        $this->portalApps = $portalApps;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getUnassignedUsers(): ?int
    {
        return $this->unassignedUsers ?? null;
    }
    /**
     * @param int|null $unassignedUsers
     */
    public function setUnassignedUsers(?int $unassignedUsers): self
    {
        $this->unassignedUsers = $unassignedUsers;

        return $this;
    }
}