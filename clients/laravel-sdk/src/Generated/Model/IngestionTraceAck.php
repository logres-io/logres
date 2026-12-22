<?php

namespace Logres\Generated\Model;

class IngestionTraceAck
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var int|null
     */
    public ?int $accepted;
    /**
     * @var int|null
     */
    public ?int $dropped;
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
    public function getAccepted(): ?int
    {
        return $this->accepted ?? null;
    }
    /**
     * @param int|null $accepted
     */
    public function setAccepted(?int $accepted): self
    {
        $this->accepted = $accepted;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getDropped(): ?int
    {
        return $this->dropped ?? null;
    }
    /**
     * @param int|null $dropped
     */
    public function setDropped(?int $dropped): self
    {
        $this->dropped = $dropped;

        return $this;
    }
}