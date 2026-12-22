<?php

namespace Logres\Generated\Model;

class ClientFlagItemResponse
{
    /**
     * @var list<string>|null
     */
    public ?array $allowedValues;
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * @var mixed|null
     */
    public $codeDefault;
    /**
     * @var mixed|null
     */
    public $defaultOverride;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $effectiveReason;
    /**
     * @var mixed|null
     */
    public $effectiveValue;
    /**
     * @var string|null
     */
    public ?string $governance;
    /**
     * @var bool|null
     */
    public ?bool $inCode;
    /**
     * @var string|null
     */
    public ?string $key;
    /**
     * @var bool|null
     */
    public ?bool $killed;
    /**
     * @var string|null
     */
    public ?string $lifecycle;
    /**
     * @var ClientOverrideResponse|null
     */
    public ?ClientOverrideResponse $override;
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
     * @return string|null
     */
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationId(): ?string
    {
        return $this->applicationId ?? null;
    }
    /**
     * @param string|null $applicationId
     */
    public function setApplicationId(?string $applicationId): self
    {
        $this->applicationId = $applicationId;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getCodeDefault()
    {
        return $this->codeDefault ?? null;
    }
    /**
     * @param mixed|null $codeDefault
     */
    public function setCodeDefault($codeDefault): self
    {
        $this->codeDefault = $codeDefault;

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
     * @return string|null
     */
    public function getEffectiveReason(): ?string
    {
        return $this->effectiveReason ?? null;
    }
    /**
     * @param string|null $effectiveReason
     */
    public function setEffectiveReason(?string $effectiveReason): self
    {
        $this->effectiveReason = $effectiveReason;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getEffectiveValue()
    {
        return $this->effectiveValue ?? null;
    }
    /**
     * @param mixed|null $effectiveValue
     */
    public function setEffectiveValue($effectiveValue): self
    {
        $this->effectiveValue = $effectiveValue;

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
     * @return bool|null
     */
    public function getInCode(): ?bool
    {
        return $this->inCode ?? null;
    }
    /**
     * @param bool|null $inCode
     */
    public function setInCode(?bool $inCode): self
    {
        $this->inCode = $inCode;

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
     * @return ClientOverrideResponse|null
     */
    public function getOverride(): ?\Logres\Generated\Model\ClientOverrideResponse
    {
        return $this->override ?? null;
    }
    /**
     * @param ClientOverrideResponse|null $override
     */
    public function setOverride(?\Logres\Generated\Model\ClientOverrideResponse $override): self
    {
        $this->override = $override;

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