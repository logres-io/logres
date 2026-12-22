<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SetRolloutRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var int|null
     */
    public ?int $rolloutPercent;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'rolloutPercent' => 'rolloutPercent'];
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
     * @return int|null
     */
    public function getRolloutPercent(): ?int
    {
        return $this->rolloutPercent ?? null;
    }
    /**
     * @param int|null $rolloutPercent
     */
    public function setRolloutPercent(?int $rolloutPercent): self
    {
        $this->rolloutPercent = $rolloutPercent;

        return $this;
    }
}