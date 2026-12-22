<?php

namespace Logres\Generated\Model;

class QuotasResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<QuotaResponse>|null
     */
    public ?array $quotas;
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
     * @return list<QuotaResponse>|null
     */
    public function getQuotas(): ?array
    {
        return $this->quotas ?? null;
    }
    /**
     * @param list<QuotaResponse>|null $quotas
     */
    public function setQuotas(?array $quotas): self
    {
        $this->quotas = $quotas;

        return $this;
    }
}