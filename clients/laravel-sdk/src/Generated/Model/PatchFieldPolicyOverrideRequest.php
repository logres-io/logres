<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class PatchFieldPolicyOverrideRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Members that follow the client again
     *
     * @var list<string>|null
     */
    public ?array $clear;
    /**
     * @var FieldPolicyOverrideValues|null
     */
    public ?FieldPolicyOverrideValues $set;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clear' => 'clear', 'set' => 'set'];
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
    public function getClear(): ?array
    {
        return $this->clear ?? null;
    }
    /**
     * @param list<string>|null $clear
     */
    public function setClear(?array $clear): self
    {
        $this->clear = $clear;

        return $this;
    }
    /**
     * @return FieldPolicyOverrideValues|null
     */
    public function getSet(): ?\Logres\Generated\Model\FieldPolicyOverrideValues
    {
        return $this->set ?? null;
    }
    /**
     * @param FieldPolicyOverrideValues|null $set
     */
    public function setSet(?\Logres\Generated\Model\FieldPolicyOverrideValues $set): self
    {
        $this->set = $set;

        return $this;
    }
}