<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SyncSearchableKeysRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The searchable keys: each 1 to 100 characters with no leading or trailing space; at most 20 per application counting those declared in the console; a key listed twice is one key
     *
     * @var list<string>|null
     */
    public ?array $keys;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'keys' => 'keys'];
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
     * @return list<string>|null
     */
    public function getKeys(): ?array
    {
        return $this->keys ?? null;
    }
    /**
     * @param list<string>|null $keys
     */
    public function setKeys(?array $keys): self
    {
        $this->keys = $keys;

        return $this;
    }
}