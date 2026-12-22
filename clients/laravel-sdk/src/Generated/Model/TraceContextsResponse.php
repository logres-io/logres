<?php

namespace Logres\Generated\Model;

class TraceContextsResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<TraceContextResponse>|null
     */
    public ?array $contexts;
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
     * @return list<TraceContextResponse>|null
     */
    public function getContexts(): ?array
    {
        return $this->contexts ?? null;
    }
    /**
     * @param list<TraceContextResponse>|null $contexts
     */
    public function setContexts(?array $contexts): self
    {
        $this->contexts = $contexts;

        return $this;
    }
}