<?php

namespace Logres\Generated\Model;

class ApplicationAccessListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var bool|null
     */
    public ?bool $allApplications;
    /**
     * @var list<ApplicationAccessResponse>|null
     */
    public ?array $applications;
    /**
     * @var int|null
     */
    public ?int $total;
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
     * @return bool|null
     */
    public function getAllApplications(): ?bool
    {
        return $this->allApplications ?? null;
    }
    /**
     * @param bool|null $allApplications
     */
    public function setAllApplications(?bool $allApplications): self
    {
        $this->allApplications = $allApplications;

        return $this;
    }
    /**
     * @return list<ApplicationAccessResponse>|null
     */
    public function getApplications(): ?array
    {
        return $this->applications ?? null;
    }
    /**
     * @param list<ApplicationAccessResponse>|null $applications
     */
    public function setApplications(?array $applications): self
    {
        $this->applications = $applications;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getTotal(): ?int
    {
        return $this->total ?? null;
    }
    /**
     * @param int|null $total
     */
    public function setTotal(?int $total): self
    {
        $this->total = $total;

        return $this;
    }
}