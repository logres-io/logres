<?php

namespace Logres\Generated\Model;

class MailTypesResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<MailTypeResponse>|null
     */
    public ?array $types;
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
     * @return list<MailTypeResponse>|null
     */
    public function getTypes(): ?array
    {
        return $this->types ?? null;
    }
    /**
     * @param list<MailTypeResponse>|null $types
     */
    public function setTypes(?array $types): self
    {
        $this->types = $types;

        return $this;
    }
}