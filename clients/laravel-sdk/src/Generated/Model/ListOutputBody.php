<?php

namespace Logres\Generated\Model;

class ListOutputBody
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<RequestDTO>|null
     */
    public ?array $requests;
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
     * @return list<RequestDTO>|null
     */
    public function getRequests(): ?array
    {
        return $this->requests ?? null;
    }
    /**
     * @param list<RequestDTO>|null $requests
     */
    public function setRequests(?array $requests): self
    {
        $this->requests = $requests;

        return $this;
    }
}