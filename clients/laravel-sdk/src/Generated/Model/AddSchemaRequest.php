<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class AddSchemaRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * JSON Schema document
     *
     * @var mixed|null
     */
    public $schema;
    /**
     * Schema version (typically semver)
     *
     * @var string|null
     */
    public ?string $version;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'schema' => 'schema', 'version' => 'version'];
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
     * @return mixed|null
     */
    public function getSchema()
    {
        return $this->schema ?? null;
    }
    /**
     * @param mixed|null $schema
     */
    public function setSchema($schema): self
    {
        $this->schema = $schema;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getVersion(): ?string
    {
        return $this->version ?? null;
    }
    /**
     * @param string|null $version
     */
    public function setVersion(?string $version): self
    {
        $this->version = $version;

        return $this;
    }
}