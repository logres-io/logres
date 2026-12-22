<?php

namespace Logres\Generated\Model;

class PushSyncCounts
{
    /**
     * @var int|null
     */
    public ?int $created;
    /**
     * @var int|null
     */
    public ?int $deleted;
    /**
     * @var int|null
     */
    public ?int $updated;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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