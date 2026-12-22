<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateDispatchPoolRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var int|null
     */
    public ?int $concurrency;
    /**
     * Omitted leaves it; blank clears it.
     *
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * Messages per minute. Omitted leaves it; 0 clears it (no limit).
     *
     * @var int|null
     */
    public ?int $rateLimit;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'concurrency' => 'concurrency', 'description' => 'description', 'name' => 'name', 'rateLimit' => 'rateLimit'];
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
     * @return int|null
     */
    public function getConcurrency(): ?int
    {
        return $this->concurrency ?? null;
    }
    /**
     * @param int|null $concurrency
     */
    public function setConcurrency(?int $concurrency): self
    {
        $this->concurrency = $concurrency;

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
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRateLimit(): ?int
    {
        return $this->rateLimit ?? null;
    }
    /**
     * @param int|null $rateLimit
     */
    public function setRateLimit(?int $rateLimit): self
    {
        $this->rateLimit = $rateLimit;

        return $this;
    }
}