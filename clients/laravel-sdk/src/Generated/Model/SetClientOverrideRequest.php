<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SetClientOverrideRequest implements AdditionalPropertiesInterface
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
    public ?bool $clearValue;
    /**
     * @var bool|null
     */
    public ?bool $locked;
    /**
     * @var list<RuleDTO>|null
     */
    public ?array $subRules;
    /**
     * @var mixed|null
     */
    public $value;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clearValue' => 'clearValue', 'locked' => 'locked', 'subRules' => 'subRules', 'value' => 'value'];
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
    public function getClearValue(): ?bool
    {
        return $this->clearValue ?? null;
    }
    /**
     * @param bool|null $clearValue
     */
    public function setClearValue(?bool $clearValue): self
    {
        $this->clearValue = $clearValue;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getLocked(): ?bool
    {
        return $this->locked ?? null;
    }
    /**
     * @param bool|null $locked
     */
    public function setLocked(?bool $locked): self
    {
        $this->locked = $locked;

        return $this;
    }
    /**
     * @return list<RuleDTO>|null
     */
    public function getSubRules(): ?array
    {
        return $this->subRules ?? null;
    }
    /**
     * @param list<RuleDTO>|null $subRules
     */
    public function setSubRules(?array $subRules): self
    {
        $this->subRules = $subRules;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getValue()
    {
        return $this->value ?? null;
    }
    /**
     * @param mixed|null $value
     */
    public function setValue($value): self
    {
        $this->value = $value;

        return $this;
    }
}