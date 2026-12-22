<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SyncProcessesByBodyRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Application code (carried in the body for /api/processes/sync)
     *
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var list<SyncProcessInputRequest>|null
     */
    public ?array $processes;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'applicationCode' => 'applicationCode', 'processes' => 'processes'];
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
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

        return $this;
    }
    /**
     * @return list<SyncProcessInputRequest>|null
     */
    public function getProcesses(): ?array
    {
        return $this->processes ?? null;
    }
    /**
     * @param list<SyncProcessInputRequest>|null $processes
     */
    public function setProcesses(?array $processes): self
    {
        $this->processes = $processes;

        return $this;
    }
}