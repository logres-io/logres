<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class AddNoteRequest implements AdditionalPropertiesInterface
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
    public ?string $category;
    /**
     * @var string|null
     */
    public ?string $text;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'category' => 'category', 'text' => 'text'];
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
    public function getCategory(): ?string
    {
        return $this->category ?? null;
    }
    /**
     * @param string|null $category
     */
    public function setCategory(?string $category): self
    {
        $this->category = $category;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getText(): ?string
    {
        return $this->text ?? null;
    }
    /**
     * @param string|null $text
     */
    public function setText(?string $text): self
    {
        $this->text = $text;

        return $this;
    }
}