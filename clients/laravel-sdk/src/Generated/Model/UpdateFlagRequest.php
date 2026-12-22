<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateFlagRequest implements AdditionalPropertiesInterface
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
    public ?bool $clearDefaultOverride;
    /**
     * @var mixed|null
     */
    public $defaultOverride;
    /**
     * @var bool|null
     */
    public ?bool $killed;
    /**
     * @var bool|null
     */
    public ?bool $rotateSalt;
    /**
     * @var list<RuleDTO>|null
     */
    public ?array $rules;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clearDefaultOverride' => 'clearDefaultOverride', 'defaultOverride' => 'defaultOverride', 'killed' => 'killed', 'rotateSalt' => 'rotateSalt', 'rules' => 'rules'];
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
    public function getClearDefaultOverride(): ?bool
    {
        return $this->clearDefaultOverride ?? null;
    }
    /**
     * @param bool|null $clearDefaultOverride
     */
    public function setClearDefaultOverride(?bool $clearDefaultOverride): self
    {
        $this->clearDefaultOverride = $clearDefaultOverride;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getDefaultOverride()
    {
        return $this->defaultOverride ?? null;
    }
    /**
     * @param mixed|null $defaultOverride
     */
    public function setDefaultOverride($defaultOverride): self
    {
        $this->defaultOverride = $defaultOverride;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getKilled(): ?bool
    {
        return $this->killed ?? null;
    }
    /**
     * @param bool|null $killed
     */
    public function setKilled(?bool $killed): self
    {
        $this->killed = $killed;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRotateSalt(): ?bool
    {
        return $this->rotateSalt ?? null;
    }
    /**
     * @param bool|null $rotateSalt
     */
    public function setRotateSalt(?bool $rotateSalt): self
    {
        $this->rotateSalt = $rotateSalt;

        return $this;
    }
    /**
     * @return list<RuleDTO>|null
     */
    public function getRules(): ?array
    {
        return $this->rules ?? null;
    }
    /**
     * @param list<RuleDTO>|null $rules
     */
    public function setRules(?array $rules): self
    {
        $this->rules = $rules;

        return $this;
    }
}