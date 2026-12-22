<?php

namespace Logres\Generated\Model;

class SetApplicationAccessResponse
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
    public ?int $added;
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
    public ?int $removed;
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
    public function getAdded(): ?int
    {
        return $this->added ?? null;
    }
    /**
     * @param int|null $added
     */
    public function setAdded(?int $added): self
    {
        $this->added = $added;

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
    public function getRemoved(): ?int
    {
        return $this->removed ?? null;
    }
    /**
     * @param int|null $removed
     */
    public function setRemoved(?int $removed): self
    {
        $this->removed = $removed;

        return $this;
    }
}