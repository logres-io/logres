<?php

namespace Logres\Generated\Model;

class AuditLogClientIDsResponse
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
    public ?array $clientIds;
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
    public function getClientIds(): ?array
    {
        return $this->clientIds ?? null;
    }
    /**
     * @param list<string>|null $clientIds
     */
    public function setClientIds(?array $clientIds): self
    {
        $this->clientIds = $clientIds;

        return $this;
    }
}