<?php

namespace Logres\Generated\Model;

class BulkIssueFieldBadgesResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<BulkIssuedFieldBadge>|null
     */
    public ?array $issued;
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
     * @return list<BulkIssuedFieldBadge>|null
     */
    public function getIssued(): ?array
    {
        return $this->issued ?? null;
    }
    /**
     * @param list<BulkIssuedFieldBadge>|null $issued
     */
    public function setIssued(?array $issued): self
    {
        $this->issued = $issued;

        return $this;
    }
}