<?php

namespace Logres\Generated\Model;

class PublicAllowedResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<string>|null
     */
    public ?array $origins;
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
     * @return list<string>|null
     */
    public function getOrigins(): ?array
    {
        return $this->origins ?? null;
    }
    /**
     * @param list<string>|null $origins
     */
    public function setOrigins(?array $origins): self
    {
        $this->origins = $origins;

        return $this;
    }
}