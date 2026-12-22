<?php

namespace Logres\Generated\Model;

class ReleaseResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * How many of the named leases the runtime held and now has ended
     *
     * @var int|null
     */
    public ?int $released;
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
    public function getReleased(): ?int
    {
        return $this->released ?? null;
    }
    /**
     * @param int|null $released
     */
    public function setReleased(?int $released): self
    {
        $this->released = $released;

        return $this;
    }
}