<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateEventTypeRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Events of this type are per-client; absent leaves it unchanged
     *
     * @var bool|null
     */
    public ?bool $clientScoped;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * Storage mode: DURABLE or STREAM; absent leaves it unchanged
     *
     * @var string|null
     */
    public ?string $storageMode;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientScoped' => 'clientScoped', 'description' => 'description', 'name' => 'name', 'storageMode' => 'storageMode'];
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
    public function getClientScoped(): ?bool
    {
        return $this->clientScoped ?? null;
    }
    /**
     * @param bool|null $clientScoped
     */
    public function setClientScoped(?bool $clientScoped): self
    {
        $this->clientScoped = $clientScoped;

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
     * @return string|null
     */
    public function getStorageMode(): ?string
    {
        return $this->storageMode ?? null;
    }
    /**
     * @param string|null $storageMode
     */
    public function setStorageMode(?string $storageMode): self
    {
        $this->storageMode = $storageMode;

        return $this;
    }
}