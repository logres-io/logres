<?php

namespace Logres\Generated\Model;

class ListResourcesOutputBody
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<OAuthResourceResponse>|null
     */
    public ?array $resources;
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
     * @return list<OAuthResourceResponse>|null
     */
    public function getResources(): ?array
    {
        return $this->resources ?? null;
    }
    /**
     * @param list<OAuthResourceResponse>|null $resources
     */
    public function setResources(?array $resources): self
    {
        $this->resources = $resources;

        return $this;
    }
}