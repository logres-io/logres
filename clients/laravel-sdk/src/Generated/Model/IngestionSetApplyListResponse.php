<?php

namespace Logres\Generated\Model;

class IngestionSetApplyListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<IngestionSetApplyResponse>|null
     */
    public ?array $applies;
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
     * @return list<IngestionSetApplyResponse>|null
     */
    public function getApplies(): ?array
    {
        return $this->applies ?? null;
    }
    /**
     * @param list<IngestionSetApplyResponse>|null $applies
     */
    public function setApplies(?array $applies): self
    {
        $this->applies = $applies;

        return $this;
    }
}