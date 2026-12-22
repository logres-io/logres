<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SetPropertyRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $value;
    /**
     * PLAIN or SECRET
     *
     * @var string|null
     */
    public ?string $valueType;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientId' => 'clientId', 'description' => 'description', 'value' => 'value', 'valueType' => 'valueType'];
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
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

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
    public function getValue(): ?string
    {
        return $this->value ?? null;
    }
    /**
     * @param string|null $value
     */
    public function setValue(?string $value): self
    {
        $this->value = $value;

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