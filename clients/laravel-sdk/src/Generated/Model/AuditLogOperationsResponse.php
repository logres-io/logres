<?php

namespace Logres\Generated\Model;

class AuditLogOperationsResponse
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
    public ?array $operations;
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
    public function getOperations(): ?array
    {
        return $this->operations ?? null;
    }
    /**
     * @param list<string>|null $operations
     */
    public function setOperations(?array $operations): self
    {
        $this->operations = $operations;

        return $this;
    }
}