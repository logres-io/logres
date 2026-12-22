<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SendPasswordResetInputBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var bool|null
     */
    public ?bool $reset2fa;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'reset2fa' => 'reset2fa'];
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
     * @return bool|null
     */
    public function getReset2fa(): ?bool
    {
        return $this->reset2fa ?? null;
    }
    /**
     * @param bool|null $reset2fa
     */
    public function setReset2fa(?bool $reset2fa): self
    {
        $this->reset2fa = $reset2fa;

        return $this;
    }
}