<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class AssignApplicationAccessRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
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
     * @var list<string>|null
     */
    public ?array $applicationIds;
    /**
     * @var bool|null
     */
    public ?bool $confirmSelfRestriction;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'allApplications' => 'allApplications', 'applicationIds' => 'applicationIds', 'confirmSelfRestriction' => 'confirmSelfRestriction'];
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
     * @return list<string>|null
     */
    public function getApplicationIds(): ?array
    {
        return $this->applicationIds ?? null;
    }
    /**
     * @param list<string>|null $applicationIds
     */
    public function setApplicationIds(?array $applicationIds): self
    {
        $this->applicationIds = $applicationIds;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getConfirmSelfRestriction(): ?bool
    {
        return $this->confirmSelfRestriction ?? null;
    }
    /**
     * @param bool|null $confirmSelfRestriction
     */
    public function setConfirmSelfRestriction(?bool $confirmSelfRestriction): self
    {
        $this->confirmSelfRestriction = $confirmSelfRestriction;

        return $this;
    }
}