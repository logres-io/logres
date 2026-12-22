<?php

namespace Logres\Generated\Model;

class SyncSearchableKeysResponse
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
     * Keys removed (removeUnlisted)
     *
     * @var int|null
     */
    public ?int $deleted;
    /**
     * The listed keys, each once, in payload order
     *
     * @var list<string>|null
     */
    public ?array $syncedCodes;
    /**
     * Listed keys that were already declared
     *
     * @var int|null
     */
    public ?int $unchanged;
    /**
     * Always 0: a key has nothing to update
     *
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
    public function getDeleted(): ?int
    {
        return $this->deleted ?? null;
    }
    /**
     * @param int|null $deleted
     */
    public function setDeleted(?int $deleted): self
    {
        $this->deleted = $deleted;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getSyncedCodes(): ?array
    {
        return $this->syncedCodes ?? null;
    }
    /**
     * @param list<string>|null $syncedCodes
     */
    public function setSyncedCodes(?array $syncedCodes): self
    {
        $this->syncedCodes = $syncedCodes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getUnchanged(): ?int
    {
        return $this->unchanged ?? null;
    }
    /**
     * @param int|null $unchanged
     */
    public function setUnchanged(?int $unchanged): self
    {
        $this->unchanged = $unchanged;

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