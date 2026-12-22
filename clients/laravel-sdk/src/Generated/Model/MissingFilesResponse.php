<?php

namespace Logres\Generated\Model;

class MissingFilesResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The SHA-256 of every file the application has not stored
     *
     * @var list<string>|null
     */
    public ?array $missing;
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
    public function getMissing(): ?array
    {
        return $this->missing ?? null;
    }
    /**
     * @param list<string>|null $missing
     */
    public function setMissing(?array $missing): self
    {
        $this->missing = $missing;

        return $this;
    }
}