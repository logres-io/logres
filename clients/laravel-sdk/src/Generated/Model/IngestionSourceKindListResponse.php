<?php

namespace Logres\Generated\Model;

class IngestionSourceKindListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<IngestionSourceKindResponse>|null
     */
    public ?array $kinds;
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
     * @return list<IngestionSourceKindResponse>|null
     */
    public function getKinds(): ?array
    {
        return $this->kinds ?? null;
    }
    /**
     * @param list<IngestionSourceKindResponse>|null $kinds
     */
    public function setKinds(?array $kinds): self
    {
        $this->kinds = $kinds;

        return $this;
    }
}