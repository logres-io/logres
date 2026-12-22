<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class PruneVersionsRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Report what would be pruned and change nothing
     *
     * @var bool|null
     */
    public ?bool $dryRun;
    /**
     * Untagged versions to keep (>= 1); omitted uses the platform setting FC_FUNCTIONS_KEEP_VERSIONS (default 20)
     *
     * @var int|null
     */
    public ?int $keep;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'dryRun' => 'dryRun', 'keep' => 'keep'];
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
}