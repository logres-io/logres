<?php

namespace Logres\Generated\Model;

class PushSyncResponse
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
     * @var PushSyncCounts|null
     */
    public ?PushSyncCounts $keys;
    /**
     * @var PushSyncCounts|null
     */
    public ?PushSyncCounts $rules;
    /**
     * @var list<string>|null
     */
    public ?array $syncedKids;
    /**
     * @var list<string>|null
     */
    public ?array $syncedPatterns;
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
     * @return PushSyncCounts|null
     */
    public function getKeys(): ?\Logres\Generated\Model\PushSyncCounts
    {
        return $this->keys ?? null;
    }
    /**
     * @param PushSyncCounts|null $keys
     */
    public function setKeys(?\Logres\Generated\Model\PushSyncCounts $keys): self
    {
        $this->keys = $keys;

        return $this;
    }
    /**
     * @return PushSyncCounts|null
     */
    public function getRules(): ?\Logres\Generated\Model\PushSyncCounts
    {
        return $this->rules ?? null;
    }
    /**
     * @param PushSyncCounts|null $rules
     */
    public function setRules(?\Logres\Generated\Model\PushSyncCounts $rules): self
    {
        $this->rules = $rules;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getSyncedKids(): ?array
    {
        return $this->syncedKids ?? null;
    }
    /**
     * @param list<string>|null $syncedKids
     */
    public function setSyncedKids(?array $syncedKids): self
    {
        $this->syncedKids = $syncedKids;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getSyncedPatterns(): ?array
    {
        return $this->syncedPatterns ?? null;
    }
    /**
     * @param list<string>|null $syncedPatterns
     */
    public function setSyncedPatterns(?array $syncedPatterns): self
    {
        $this->syncedPatterns = $syncedPatterns;

        return $this;
    }
}