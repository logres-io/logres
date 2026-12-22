<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class ApplyIngestionSetRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The files the items were read from, as they are in the repository; kept with the apply (at most 2 MB in all)
     *
     * @var list<SetFile>|null
     */
    public ?array $files;
    /**
     * The set's ingestions, no two of the same application, client and code
     *
     * @var list<IngestionSetItem>|null
     */
    public ?array $items;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'files' => 'files', 'items' => 'items'];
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
     * @return list<SetFile>|null
     */
    public function getFiles(): ?array
    {
        return $this->files ?? null;
    }
    /**
     * @param list<SetFile>|null $files
     */
    public function setFiles(?array $files): self
    {
        $this->files = $files;

        return $this;
    }
    /**
     * @return list<IngestionSetItem>|null
     */
    public function getItems(): ?array
    {
        return $this->items ?? null;
    }
    /**
     * @param list<IngestionSetItem>|null $items
     */
    public function setItems(?array $items): self
    {
        $this->items = $items;

        return $this;
    }
}