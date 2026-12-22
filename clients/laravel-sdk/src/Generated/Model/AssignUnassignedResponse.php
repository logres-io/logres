<?php

namespace Logres\Generated\Model;

class AssignUnassignedResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var int|null
     */
    public ?int $assigned;
    /**
     * @var string|null
     */
    public ?string $portalAppCode;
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
     * @return int|null
     */
    public function getAssigned(): ?int
    {
        return $this->assigned ?? null;
    }
    /**
     * @param int|null $assigned
     */
    public function setAssigned(?int $assigned): self
    {
        $this->assigned = $assigned;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPortalAppCode(): ?string
    {
        return $this->portalAppCode ?? null;
    }
    /**
     * @param string|null $portalAppCode
     */
    public function setPortalAppCode(?string $portalAppCode): self
    {
        $this->portalAppCode = $portalAppCode;

        return $this;
    }
}