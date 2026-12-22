<?php

namespace Logres\Generated\Model;

class DNSRecord
{
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $provider;
    /**
     * @var string|null
     */
    public ?string $purpose;
    /**
     * @var string|null
     */
    public ?string $type;
    /**
     * @var string|null
     */
    public ?string $value;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
    public function getProvider(): ?string
    {
        return $this->provider ?? null;
    }
    /**
     * @param string|null $provider
     */
    public function setProvider(?string $provider): self
    {
        $this->provider = $provider;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPurpose(): ?string
    {
        return $this->purpose ?? null;
    }
    /**
     * @param string|null $purpose
     */
    public function setPurpose(?string $purpose): self
    {
        $this->purpose = $purpose;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type ?? null;
    }
    /**
     * @param string|null $type
     */
    public function setType(?string $type): self
    {
        $this->type = $type;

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
}