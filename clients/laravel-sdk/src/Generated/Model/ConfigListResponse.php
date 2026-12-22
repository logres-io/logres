<?php

namespace Logres\Generated\Model;

class ConfigListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<ConfigResponse>|null
     */
    public ?array $items;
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
     * @return list<ConfigResponse>|null
     */
    public function getItems(): ?array
    {
        return $this->items ?? null;
    }
    /**
     * @param list<ConfigResponse>|null $items
     */
    public function setItems(?array $items): self
    {
        $this->items = $items;

        return $this;
    }
}