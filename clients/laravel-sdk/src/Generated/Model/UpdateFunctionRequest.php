<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateFunctionRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Set true to move the function back to the default runner pool
     *
     * @var bool|null
     */
    public ?bool $clearPool;
    /**
     * Set true to return the function to its application's service account
     *
     * @var bool|null
     */
    public ?bool $clearServiceAccount;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var LimitsDTO|null
     */
    public ?LimitsDTO $limits;
    /**
     * @var string|null
     */
    public ?string $pool;
    /**
     * Set the webhook verifier service account (id or code); must exist, be active and be reachable by the caller
     *
     * @var string|null
     */
    public ?string $serviceAccountId;
    /**
     * @var bool|null
     */
    public ?bool $warm;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clearPool' => 'clearPool', 'clearServiceAccount' => 'clearServiceAccount', 'description' => 'description', 'limits' => 'limits', 'pool' => 'pool', 'serviceAccountId' => 'serviceAccountId', 'warm' => 'warm'];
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
    public function getClearPool(): ?bool
    {
        return $this->clearPool ?? null;
    }
    /**
     * @param bool|null $clearPool
     */
    public function setClearPool(?bool $clearPool): self
    {
        $this->clearPool = $clearPool;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getClearServiceAccount(): ?bool
    {
        return $this->clearServiceAccount ?? null;
    }
    /**
     * @param bool|null $clearServiceAccount
     */
    public function setClearServiceAccount(?bool $clearServiceAccount): self
    {
        $this->clearServiceAccount = $clearServiceAccount;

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
     * @return LimitsDTO|null
     */
    public function getLimits(): ?\Logres\Generated\Model\LimitsDTO
    {
        return $this->limits ?? null;
    }
    /**
     * @param LimitsDTO|null $limits
     */
    public function setLimits(?\Logres\Generated\Model\LimitsDTO $limits): self
    {
        $this->limits = $limits;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPool(): ?string
    {
        return $this->pool ?? null;
    }
    /**
     * @param string|null $pool
     */
    public function setPool(?string $pool): self
    {
        $this->pool = $pool;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getServiceAccountId(): ?string
    {
        return $this->serviceAccountId ?? null;
    }
    /**
     * @param string|null $serviceAccountId
     */
    public function setServiceAccountId(?string $serviceAccountId): self
    {
        $this->serviceAccountId = $serviceAccountId;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getWarm(): ?bool
    {
        return $this->warm ?? null;
    }
    /**
     * @param bool|null $warm
     */
    public function setWarm(?bool $warm): self
    {
        $this->warm = $warm;

        return $this;
    }
}