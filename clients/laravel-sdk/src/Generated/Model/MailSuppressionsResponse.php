<?php

namespace Logres\Generated\Model;

class MailSuppressionsResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<MailSuppressionResponse>|null
     */
    public ?array $suppressions;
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
     * @return list<MailSuppressionResponse>|null
     */
    public function getSuppressions(): ?array
    {
        return $this->suppressions ?? null;
    }
    /**
     * @param list<MailSuppressionResponse>|null $suppressions
     */
    public function setSuppressions(?array $suppressions): self
    {
        $this->suppressions = $suppressions;

        return $this;
    }
}