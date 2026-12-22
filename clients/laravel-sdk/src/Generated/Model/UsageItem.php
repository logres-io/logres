<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UsageItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The client's identifier (or its clt_ id); the caller must reach it and the meter's application serve it
     *
     * @var string|null
     */
    public ?string $clientCode;
    /**
     * 1 to 100 characters
     *
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * The entry's id, 1 to 64 characters [0-9A-Za-z_-]: an item whose id and occurredAt the application already sent is answered DUPLICATE and counted once
     *
     * @var string|null
     */
    public ?string $id;
    /**
     * A synced meter of the caller's application, {application}:{subdomain}:{aggregate}:{meter}
     *
     * @var string|null
     */
    public ?string $meter;
    /**
     * RFC 3339; decides the UTC hour, day and month the usage is counted in
     *
     * @var string|null
     */
    public ?string $occurredAt;
    /**
     * A JSON integer from 1 to 1000000000000
     *
     * @var mixed|null
     */
    public $quantity;
    /**
     * Optional, at most 200 characters: the id of the thing the usage is for, never personal data
     *
     * @var string|null
     */
    public ?string $reference;
    public function definedProperties(): array
    {
        return ['clientCode' => 'clientCode', 'correlationId' => 'correlationId', 'id' => 'id', 'meter' => 'meter', 'occurredAt' => 'occurredAt', 'quantity' => 'quantity', 'reference' => 'reference'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getClientCode(): ?string
    {
        return $this->clientCode ?? null;
    }
    /**
     * @param string|null $clientCode
     */
    public function setClientCode(?string $clientCode): self
    {
        $this->clientCode = $clientCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCorrelationId(): ?string
    {
        return $this->correlationId ?? null;
    }
    /**
     * @param string|null $correlationId
     */
    public function setCorrelationId(?string $correlationId): self
    {
        $this->correlationId = $correlationId;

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
     * @return string|null
     */
    public function getMeter(): ?string
    {
        return $this->meter ?? null;
    }
    /**
     * @param string|null $meter
     */
    public function setMeter(?string $meter): self
    {
        $this->meter = $meter;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOccurredAt(): ?string
    {
        return $this->occurredAt ?? null;
    }
    /**
     * @param string|null $occurredAt
     */
    public function setOccurredAt(?string $occurredAt): self
    {
        $this->occurredAt = $occurredAt;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getQuantity()
    {
        return $this->quantity ?? null;
    }
    /**
     * @param mixed|null $quantity
     */
    public function setQuantity($quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->reference ?? null;
    }
    /**
     * @param string|null $reference
     */
    public function setReference(?string $reference): self
    {
        $this->reference = $reference;

        return $this;
    }
}