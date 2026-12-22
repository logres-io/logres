<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SyncOpenapiRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The OpenAPI document (OpenAPI 3.x or Swagger 2.x)
     *
     * @var mixed|null
     */
    public $spec;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'spec' => 'spec'];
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
    public function getSpec()
    {
        return $this->spec ?? null;
    }
    /**
     * @param mixed|null $spec
     */
    public function setSpec($spec): self
    {
        $this->spec = $spec;

        return $this;
    }
}