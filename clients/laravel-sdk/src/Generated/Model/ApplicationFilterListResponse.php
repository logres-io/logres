<?php

namespace Logres\Generated\Model;

class ApplicationFilterListResponse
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
    public ?array $applicationCodes;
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
    public function getApplicationCodes(): ?array
    {
        return $this->applicationCodes ?? null;
    }
    /**
     * @param list<string>|null $applicationCodes
     */
    public function setApplicationCodes(?array $applicationCodes): self
    {
        $this->applicationCodes = $applicationCodes;

        return $this;
    }
}