<?php

namespace Logres\Generated\Model;

class PrincipalAvailableApplicationsResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<PrincipalAvailableApplication>|null
     */
    public ?array $applications;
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
     * @return list<PrincipalAvailableApplication>|null
     */
    public function getApplications(): ?array
    {
        return $this->applications ?? null;
    }
    /**
     * @param list<PrincipalAvailableApplication>|null $applications
     */
    public function setApplications(?array $applications): self
    {
        $this->applications = $applications;

        return $this;
    }
}