<?php

namespace Logres\Generated\Model;

class SyncFlagRequestItem
{
    /**
     * @var list<string>|null
     */
    public ?array $allowedValues;
    /**
     * @var mixed|null
     */
    public $defaultValue;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var bool|null
     */
    public ?bool $exposeToClient;
    /**
     * @var string|null
     */
    public ?string $governance;
    /**
     * @var string|null
     */
    public ?string $key;
    /**
     * @var string|null
     */
    public ?string $lifecycle;
    /**
     * @var string|null
     */
    public ?string $reviewAfter;
    /**
     * @var string|null
     */
    public ?string $valueType;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<string>|null
     */
    public function getAllowedValues(): ?array
    {
        return $this->allowedValues ?? null;
    }
    /**
     * @param list<string>|null $allowedValues
     */
    public function setAllowedValues(?array $allowedValues): self
    {
        $this->allowedValues = $allowedValues;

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
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getExposeToClient(): ?bool
    {
        return $this->exposeToClient ?? null;
    }
    /**
     * @param bool|null $exposeToClient
     */
    public function setExposeToClient(?bool $exposeToClient): self
    {
        $this->exposeToClient = $exposeToClient;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getGovernance(): ?string
    {
        return $this->governance ?? null;
    }
    /**
     * @param string|null $governance
     */
    public function setGovernance(?string $governance): self
    {
        $this->governance = $governance;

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
     * @return string|null
     */
    public function getLifecycle(): ?string
    {
        return $this->lifecycle ?? null;
    }
    /**
     * @param string|null $lifecycle
     */
    public function setLifecycle(?string $lifecycle): self
    {
        $this->lifecycle = $lifecycle;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReviewAfter(): ?string
    {
        return $this->reviewAfter ?? null;
    }
    /**
     * @param string|null $reviewAfter
     */
    public function setReviewAfter(?string $reviewAfter): self
    {
        $this->reviewAfter = $reviewAfter;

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