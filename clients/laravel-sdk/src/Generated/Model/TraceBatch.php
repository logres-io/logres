<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class TraceBatch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $pool;
    /**
     * @var list<TraceRecord>|null
     */
    public ?array $records;
    /**
     * @var string|null
     */
    public ?string $runnerId;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'pool' => 'pool', 'records' => 'records', 'runnerId' => 'runnerId'];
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
     * @return string|null
     */
    public function getPool(): ?string
    {
        return $this->pool ?? null;
    }
    /**
     * @param string|null $pool
     */
    public function setPool(?string $pool): self
    {
        $this->pool = $pool;

        return $this;
    }
    /**
     * @return list<TraceRecord>|null
     */
    public function getRecords(): ?array
    {
        return $this->records ?? null;
    }
    /**
     * @param list<TraceRecord>|null $records
     */
    public function setRecords(?array $records): self
    {
        $this->records = $records;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRunnerId(): ?string
    {
        return $this->runnerId ?? null;
    }
    /**
     * @param string|null $runnerId
     */
    public function setRunnerId(?string $runnerId): self
    {
        $this->runnerId = $runnerId;

        return $this;
    }
}