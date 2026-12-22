<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class MissingFilesRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Lower-case hex SHA-256 of each file (at most 5000)
     *
     * @var list<string>|null
     */
    public ?array $sha256;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'sha256' => 'sha256'];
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
    public function getSha256(): ?array
    {
        return $this->sha256 ?? null;
    }
    /**
     * @param list<string>|null $sha256
     */
    public function setSha256(?array $sha256): self
    {
        $this->sha256 = $sha256;

        return $this;
    }
}