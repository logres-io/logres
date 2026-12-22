<?php

namespace Logres\Generated\Model;

class DeleteClientPhotosResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * How many photos were deleted; 0 when the client held none
     *
     * @var int|null
     */
    public ?int $removed;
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
     * @return int|null
     */
    public function getRemoved(): ?int
    {
        return $this->removed ?? null;
    }
    /**
     * @param int|null $removed
     */
    public function setRemoved(?int $removed): self
    {
        $this->removed = $removed;

        return $this;
    }
}