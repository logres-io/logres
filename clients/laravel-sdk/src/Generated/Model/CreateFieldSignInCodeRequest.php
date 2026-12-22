<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateFieldSignInCodeRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The application the worker is signed in to
     *
     * @var string|null
     */
    public ?string $appCode;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'appCode' => 'appCode'];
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
    public function getAppCode(): ?string
    {
        return $this->appCode ?? null;
    }
    /**
     * @param string|null $appCode
     */
    public function setAppCode(?string $appCode): self
    {
        $this->appCode = $appCode;

        return $this;
    }
}