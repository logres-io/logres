<?php

namespace Logres\Generated\Model;

class FlagSummaryResponse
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
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var mixed|null
     */
    public $defaultOverride;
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
    public ?string $id;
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
     * @var int|null
     */
    public ?int $overrideCount;
    /**
     * @var bool|null
     */
    public ?bool $pastReview;
    /**
     * @var string|null
     */
    public ?string $reviewAfter;
    /**
     * @var int|null
     */
    public ?int $ruleCount;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var string|null
     */
    public ?string $valueType;
    /**
     * @var int|null
     */
    public ?int $version;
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
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt ?? null;
    }
    /**
     * @param \DateTime|null $createdAt
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;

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
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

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
     * @return int|null
     */
    public function getOverrideCount(): ?int
    {
        return $this->overrideCount ?? null;
    }
    /**
     * @param int|null $overrideCount
     */
    public function setOverrideCount(?int $overrideCount): self
    {
        $this->overrideCount = $overrideCount;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getPastReview(): ?bool
    {
        return $this->pastReview ?? null;
    }
    /**
     * @param bool|null $pastReview
     */
    public function setPastReview(?bool $pastReview): self
    {
        $this->pastReview = $pastReview;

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
     * @return int|null
     */
    public function getRuleCount(): ?int
    {
        return $this->ruleCount ?? null;
    }
    /**
     * @param int|null $ruleCount
     */
    public function setRuleCount(?int $ruleCount): self
    {
        $this->ruleCount = $ruleCount;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt ?? null;
    }
    /**
     * @param \DateTime|null $updatedAt
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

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
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version ?? null;
    }
    /**
     * @param int|null $version
     */
    public function setVersion(?int $version): self
    {
        $this->version = $version;

        return $this;
    }
}