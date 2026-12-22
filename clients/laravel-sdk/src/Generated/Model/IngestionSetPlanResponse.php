<?php

namespace Logres\Generated\Model;

class IngestionSetPlanResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The recorded apply; absent for a dry run and for an apply that changed nothing
     *
     * @var string|null
     */
    public ?string $applyId;
    /**
     * Each item of the set, then each ingestion removed from it
     *
     * @var list<SetChange>|null
     */
    public ?array $changes;
    /**
     * @var bool|null
     */
    public ?bool $dryRun;
    /**
     * @var string|null
     */
    public ?string $name;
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
    public function getApplyId(): ?string
    {
        return $this->applyId ?? null;
    }
    /**
     * @param string|null $applyId
     */
    public function setApplyId(?string $applyId): self
    {
        $this->applyId = $applyId;

        return $this;
    }
    /**
     * @return list<SetChange>|null
     */
    public function getChanges(): ?array
    {
        return $this->changes ?? null;
    }
    /**
     * @param list<SetChange>|null $changes
     */
    public function setChanges(?array $changes): self
    {
        $this->changes = $changes;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getDryRun(): ?bool
    {
        return $this->dryRun ?? null;
    }
    /**
     * @param bool|null $dryRun
     */
    public function setDryRun(?bool $dryRun): self
    {
        $this->dryRun = $dryRun;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
}