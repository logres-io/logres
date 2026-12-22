<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateJobsRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<JobRecord>|null
     */
    public ?array $records;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'records' => 'records'];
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
     * @return list<JobRecord>|null
     */
    public function getRecords(): ?array
    {
        return $this->records ?? null;
    }
    /**
     * @param list<JobRecord>|null $records
     */
    public function setRecords(?array $records): self
    {
        $this->records = $records;

        return $this;
    }
}