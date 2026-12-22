<?php

namespace Logres\Generated\Model;

class Snapshot
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $application;
    /**
     * @var list<SnapshotFlagState>|null
     */
    public ?array $flags;
    /**
     * @var string|null
     */
    public ?string $revision;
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
     * @return string|null
     */
    public function getApplication(): ?string
    {
        return $this->application ?? null;
    }
    /**
     * @param string|null $application
     */
    public function setApplication(?string $application): self
    {
        $this->application = $application;

        return $this;
    }
    /**
     * @return list<SnapshotFlagState>|null
     */
    public function getFlags(): ?array
    {
        return $this->flags ?? null;
    }
    /**
     * @param list<SnapshotFlagState>|null $flags
     */
    public function setFlags(?array $flags): self
    {
        $this->flags = $flags;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRevision(): ?string
    {
        return $this->revision ?? null;
    }
    /**
     * @param string|null $revision
     */
    public function setRevision(?string $revision): self
    {
        $this->revision = $revision;

        return $this;
    }
}