<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class IngestionTraceBatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<IngestionTraceRecord>|null
     */
    public ?array $records;
    /**
     * @var string|null
     */
    public ?string $runtimeId;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'records' => 'records', 'runtimeId' => 'runtimeId'];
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
     * @return list<IngestionTraceRecord>|null
     */
    public function getRecords(): ?array
    {
        return $this->records ?? null;
    }
    /**
     * @param list<IngestionTraceRecord>|null $records
     */
    public function setRecords(?array $records): self
    {
        $this->records = $records;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntimeId(): ?string
    {
        return $this->runtimeId ?? null;
    }
    /**
     * @param string|null $runtimeId
     */
    public function setRuntimeId(?string $runtimeId): self
    {
        $this->runtimeId = $runtimeId;

        return $this;
    }
}