<?php

namespace Logres\Generated\Model;

class SyncPushKeysRequest
{
    /**
     * At most 4 public Ed25519 keys: the current and the previous during a rotation
     *
     * @var list<SyncPushKeyRequest>|null
     */
    public ?array $keys;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<SyncPushKeyRequest>|null
     */
    public function getKeys(): ?array
    {
        return $this->keys ?? null;
    }
    /**
     * @param list<SyncPushKeyRequest>|null $keys
     */
    public function setKeys(?array $keys): self
    {
        $this->keys = $keys;

        return $this;
    }
}