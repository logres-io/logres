<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class PublishVersionRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Lowercase hex sha256 of a previously-uploaded artifact
     *
     * @var string|null
     */
    public ?string $digest;
    /**
     * "wasm" (default), "js" or "jvm" (a jar)
     *
     * @var string|null
     */
    public ?string $runtime;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'digest' => 'digest', 'runtime' => 'runtime'];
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
    public function getDigest(): ?string
    {
        return $this->digest ?? null;
    }
    /**
     * @param string|null $digest
     */
    public function setDigest(?string $digest): self
    {
        $this->digest = $digest;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntime(): ?string
    {
        return $this->runtime ?? null;
    }
    /**
     * @param string|null $runtime
     */
    public function setRuntime(?string $runtime): self
    {
        $this->runtime = $runtime;

        return $this;
    }
}