<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SyncScheduledJobsRequest implements AdditionalPropertiesInterface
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
    public ?bool $archiveUnlisted;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var list<SyncScheduledJobInputRequest>|null
     */
    public ?array $jobs;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'archiveUnlisted' => 'archiveUnlisted', 'clientId' => 'clientId', 'jobs' => 'jobs'];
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
    public function getArchiveUnlisted(): ?bool
    {
        return $this->archiveUnlisted ?? null;
    }
    /**
     * @param bool|null $archiveUnlisted
     */
    public function setArchiveUnlisted(?bool $archiveUnlisted): self
    {
        $this->archiveUnlisted = $archiveUnlisted;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

        return $this;
    }
    /**
     * @return list<SyncScheduledJobInputRequest>|null
     */
    public function getJobs(): ?array
    {
        return $this->jobs ?? null;
    }
    /**
     * @param list<SyncScheduledJobInputRequest>|null $jobs
     */
    public function setJobs(?array $jobs): self
    {
        $this->jobs = $jobs;

        return $this;
    }
}