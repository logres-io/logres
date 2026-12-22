<?php

namespace Logres\Generated\Model;

class PruneVersionsResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Stored artifacts removed because no remaining version references them
     *
     * @var int|null
     */
    public ?int $artifactsDeleted;
    /**
     * @var bool|null
     */
    public ?bool $dryRun;
    /**
     * @var int|null
     */
    public ?int $keep;
    /**
     * Versions deleted (would be deleted, on a dry run), oldest first
     *
     * @var list<PrunedVersionResponse>|null
     */
    public ?array $pruned;
    /**
     * Untagged versions before pruning
     *
     * @var int|null
     */
    public ?int $untagged;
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
     * @return int|null
     */
    public function getArtifactsDeleted(): ?int
    {
        return $this->artifactsDeleted ?? null;
    }
    /**
     * @param int|null $artifactsDeleted
     */
    public function setArtifactsDeleted(?int $artifactsDeleted): self
    {
        $this->artifactsDeleted = $artifactsDeleted;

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
     * @return int|null
     */
    public function getKeep(): ?int
    {
        return $this->keep ?? null;
    }
    /**
     * @param int|null $keep
     */
    public function setKeep(?int $keep): self
    {
        $this->keep = $keep;

        return $this;
    }
    /**
     * @return list<PrunedVersionResponse>|null
     */
    public function getPruned(): ?array
    {
        return $this->pruned ?? null;
    }
    /**
     * @param list<PrunedVersionResponse>|null $pruned
     */
    public function setPruned(?array $pruned): self
    {
        $this->pruned = $pruned;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getUntagged(): ?int
    {
        return $this->untagged ?? null;
    }
    /**
     * @param int|null $untagged
     */
    public function setUntagged(?int $untagged): self
    {
        $this->untagged = $untagged;

        return $this;
    }
}