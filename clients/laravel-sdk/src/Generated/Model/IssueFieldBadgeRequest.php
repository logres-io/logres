<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class IssueFieldBadgeRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * A note for the printed badge (at most 255 characters)
     *
     * @var string|null
     */
    public ?string $label;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'label' => 'label'];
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
    public function getLabel(): ?string
    {
        return $this->label ?? null;
    }
    /**
     * @param string|null $label
     */
    public function setLabel(?string $label): self
    {
        $this->label = $label;

        return $this;
    }
}