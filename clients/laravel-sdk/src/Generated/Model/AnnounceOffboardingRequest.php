<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class AnnounceOffboardingRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Every application enabled for the client now, one offboarding each
     *
     * @var bool|null
     */
    public ?bool $allApplications;
    /**
     * The applications to offboard the client from; each must be enabled for it
     *
     * @var list<string>|null
     */
    public ?array $applicationIds;
    /**
     * By when the applications must have destroyed the client's data; at least the minimum notice ahead
     *
     * @var \DateTime|null
     */
    public ?\DateTime $offboardDate;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'allApplications' => 'allApplications', 'applicationIds' => 'applicationIds', 'offboardDate' => 'offboardDate'];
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
     * @return \DateTime|null
     */
    public function getOffboardDate(): ?\DateTime
    {
        return $this->offboardDate ?? null;
    }
    /**
     * @param \DateTime|null $offboardDate
     */
    public function setOffboardDate(?\DateTime $offboardDate): self
    {
        $this->offboardDate = $offboardDate;

        return $this;
    }
}