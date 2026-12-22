<?php

namespace Logres\Generated\Model;

class IngestionHistoryResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<IngestionHistoryEntry>|null
     */
    public ?array $entries;
    /**
     * @var bool|null
     */
    public ?bool $hasMore;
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
     * @return list<IngestionHistoryEntry>|null
     */
    public function getEntries(): ?array
    {
        return $this->entries ?? null;
    }
    /**
     * @param list<IngestionHistoryEntry>|null $entries
     */
    public function setEntries(?array $entries): self
    {
        $this->entries = $entries;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHasMore(): ?bool
    {
        return $this->hasMore ?? null;
    }
    /**
     * @param bool|null $hasMore
     */
    public function setHasMore(?bool $hasMore): self
    {
        $this->hasMore = $hasMore;

        return $this;
    }
}