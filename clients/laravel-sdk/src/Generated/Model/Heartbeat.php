<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class Heartbeat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var BudgetReport|null
     */
    public ?BudgetReport $budget;
    /**
     * @var RunnerCapabilities|null
     */
    public ?RunnerCapabilities $capabilities;
    /**
     * @var string|null
     */
    public ?string $pool;
    /**
     * @var int|null
     */
    public ?int $revision;
    /**
     * @var string|null
     */
    public ?string $runnerId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $startedAt;
    /**
     * @var list<VersionReport>|null
     */
    public ?array $versions;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'budget' => 'budget', 'capabilities' => 'capabilities', 'pool' => 'pool', 'revision' => 'revision', 'runnerId' => 'runnerId', 'startedAt' => 'startedAt', 'versions' => 'versions'];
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
     * @return BudgetReport|null
     */
    public function getBudget(): ?\Logres\Generated\Model\BudgetReport
    {
        return $this->budget ?? null;
    }
    /**
     * @param BudgetReport|null $budget
     */
    public function setBudget(?\Logres\Generated\Model\BudgetReport $budget): self
    {
        $this->budget = $budget;

        return $this;
    }
    /**
     * @return RunnerCapabilities|null
     */
    public function getCapabilities(): ?\Logres\Generated\Model\RunnerCapabilities
    {
        return $this->capabilities ?? null;
    }
    /**
     * @param RunnerCapabilities|null $capabilities
     */
    public function setCapabilities(?\Logres\Generated\Model\RunnerCapabilities $capabilities): self
    {
        $this->capabilities = $capabilities;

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
     * @return int|null
     */
    public function getRevision(): ?int
    {
        return $this->revision ?? null;
    }
    /**
     * @param int|null $revision
     */
    public function setRevision(?int $revision): self
    {
        $this->revision = $revision;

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
    /**
     * @return \DateTime|null
     */
    public function getStartedAt(): ?\DateTime
    {
        return $this->startedAt ?? null;
    }
    /**
     * @param \DateTime|null $startedAt
     */
    public function setStartedAt(?\DateTime $startedAt): self
    {
        $this->startedAt = $startedAt;

        return $this;
    }
    /**
     * @return list<VersionReport>|null
     */
    public function getVersions(): ?array
    {
        return $this->versions ?? null;
    }
    /**
     * @param list<VersionReport>|null $versions
     */
    public function setVersions(?array $versions): self
    {
        $this->versions = $versions;

        return $this;
    }
}