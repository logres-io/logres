<?php

namespace Logres\Generated\Model;

class SyncFlagsResponse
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
    public ?string $applicationCode;
    /**
     * @var int|null
     */
    public ?int $created;
    /**
     * @var int|null
     */
    public ?int $orphaned;
    /**
     * @var string|null
     */
    public ?string $revision;
    /**
     * @var list<string>|null
     */
    public ?array $syncedKeys;
    /**
     * @var int|null
     */
    public ?int $updated;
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
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getCreated(): ?int
    {
        return $this->created ?? null;
    }
    /**
     * @param int|null $created
     */
    public function setCreated(?int $created): self
    {
        $this->created = $created;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getOrphaned(): ?int
    {
        return $this->orphaned ?? null;
    }
    /**
     * @param int|null $orphaned
     */
    public function setOrphaned(?int $orphaned): self
    {
        $this->orphaned = $orphaned;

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
    /**
     * @return list<string>|null
     */
    public function getSyncedKeys(): ?array
    {
        return $this->syncedKeys ?? null;
    }
    /**
     * @param list<string>|null $syncedKeys
     */
    public function setSyncedKeys(?array $syncedKeys): self
    {
        $this->syncedKeys = $syncedKeys;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getUpdated(): ?int
    {
        return $this->updated ?? null;
    }
    /**
     * @param int|null $updated
     */
    public function setUpdated(?int $updated): self
    {
        $this->updated = $updated;

        return $this;
    }
}