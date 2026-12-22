<?php

namespace Logres\Generated\Model;

class IngestionFailureListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<IngestionFailureResponse>|null
     */
    public ?array $failures;
    /**
     * @var bool|null
     */
    public ?bool $hasMore;
    /**
     * Pass as after to read the next page; absent on the last
     *
     * @var string|null
     */
    public ?string $nextCursor;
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
     * @return list<IngestionFailureResponse>|null
     */
    public function getFailures(): ?array
    {
        return $this->failures ?? null;
    }
    /**
     * @param list<IngestionFailureResponse>|null $failures
     */
    public function setFailures(?array $failures): self
    {
        $this->failures = $failures;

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
    /**
     * @return string|null
     */
    public function getNextCursor(): ?string
    {
        return $this->nextCursor ?? null;
    }
    /**
     * @param string|null $nextCursor
     */
    public function setNextCursor(?string $nextCursor): self
    {
        $this->nextCursor = $nextCursor;

        return $this;
    }
}