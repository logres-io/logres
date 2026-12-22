<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class BulkIssueFieldBadgesRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * 1 to 200 workers, all in clients the caller can access; otherwise nothing is issued
     *
     * @var list<string>|null
     */
    public ?array $workerIds;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'workerIds' => 'workerIds'];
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
     * @return list<string>|null
     */
    public function getWorkerIds(): ?array
    {
        return $this->workerIds ?? null;
    }
    /**
     * @param list<string>|null $workerIds
     */
    public function setWorkerIds(?array $workerIds): self
    {
        $this->workerIds = $workerIds;

        return $this;
    }
}