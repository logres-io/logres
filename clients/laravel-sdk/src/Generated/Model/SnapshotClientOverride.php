<?php

namespace Logres\Generated\Model;

class SnapshotClientOverride
{
    /**
     * @var string|null
     */
    public ?string $clientIdentifier;
    /**
     * @var bool|null
     */
    public ?bool $locked;
    /**
     * @var list<Rule>|null
     */
    public ?array $subRules;
    /**
     * @var mixed|null
     */
    public $value;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getClientIdentifier(): ?string
    {
        return $this->clientIdentifier ?? null;
    }
    /**
     * @param string|null $clientIdentifier
     */
    public function setClientIdentifier(?string $clientIdentifier): self
    {
        $this->clientIdentifier = $clientIdentifier;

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
     * @return list<Rule>|null
     */
    public function getSubRules(): ?array
    {
        return $this->subRules ?? null;
    }
    /**
     * @param list<Rule>|null $subRules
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