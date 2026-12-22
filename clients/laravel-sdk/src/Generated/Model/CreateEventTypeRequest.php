<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateEventTypeRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Ignored. Event types are platform-wide and have no client; a value is accepted for compatibility and not stored (creating an event type needs anchor scope). Use clientScoped to mark events of this type as carried per client.
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * Events of this type are per-client
     *
     * @var bool|null
     */
    public ?bool $clientScoped;
    /**
     * Event type code in application:subdomain:aggregate:event format
     *
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * Human-readable event type name
     *
     * @var string|null
     */
    public ?string $name;
    /**
     * Optional JSON Schema for the initial spec version
     *
     * @var mixed|null
     */
    public $schema;
    /**
     * Storage mode: DURABLE (default) or STREAM (ephemeral telemetry)
     *
     * @var string|null
     */
    public ?string $storageMode;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientId' => 'clientId', 'clientScoped' => 'clientScoped', 'code' => 'code', 'description' => 'description', 'name' => 'name', 'schema' => 'schema', 'storageMode' => 'storageMode'];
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
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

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
     * @return mixed|null
     */
    public function getSchema()
    {
        return $this->schema ?? null;
    }
    /**
     * @param mixed|null $schema
     */
    public function setSchema($schema): self
    {
        $this->schema = $schema;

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