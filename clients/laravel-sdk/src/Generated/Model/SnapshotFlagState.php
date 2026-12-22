<?php

namespace Logres\Generated\Model;

class SnapshotFlagState
{
    /**
     * @var iterable<string, SnapshotClientOverride>|null
     */
    public ?iterable $clientOverrides;
    /**
     * @var mixed|null
     */
    public $defaultValue;
    /**
     * @var string|null
     */
    public ?string $key;
    /**
     * @var bool|null
     */
    public ?bool $killed;
    /**
     * @var list<Rule>|null
     */
    public ?array $rules;
    /**
     * @var string|null
     */
    public ?string $salt;
    /**
     * @var string|null
     */
    public ?string $valueType;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return iterable<string, SnapshotClientOverride>|null
     */
    public function getClientOverrides(): ?iterable
    {
        return $this->clientOverrides ?? null;
    }
    /**
     * @param iterable<string, SnapshotClientOverride>|null $clientOverrides
     */
    public function setClientOverrides(?iterable $clientOverrides): self
    {
        $this->clientOverrides = $clientOverrides;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getDefaultValue()
    {
        return $this->defaultValue ?? null;
    }
    /**
     * @param mixed|null $defaultValue
     */
    public function setDefaultValue($defaultValue): self
    {
        $this->defaultValue = $defaultValue;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getKey(): ?string
    {
        return $this->key ?? null;
    }
    /**
     * @param string|null $key
     */
    public function setKey(?string $key): self
    {
        $this->key = $key;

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
     * @return list<Rule>|null
     */
    public function getRules(): ?array
    {
        return $this->rules ?? null;
    }
    /**
     * @param list<Rule>|null $rules
     */
    public function setRules(?array $rules): self
    {
        $this->rules = $rules;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSalt(): ?string
    {
        return $this->salt ?? null;
    }
    /**
     * @param string|null $salt
     */
    public function setSalt(?string $salt): self
    {
        $this->salt = $salt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getValueType(): ?string
    {
        return $this->valueType ?? null;
    }
    /**
     * @param string|null $valueType
     */
    public function setValueType(?string $valueType): self
    {
        $this->valueType = $valueType;

        return $this;
    }
}