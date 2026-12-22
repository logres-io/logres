<?php

namespace Logres\Generated\Model;

class IngestionTraceLogResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Pass as cursor to fetch the next (older) page; null on the last page
     *
     * @var string|null
     */
    public ?string $nextCursor;
    /**
     * @var list<IngestionTraceRecordResponse>|null
     */
    public ?array $records;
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
    /**
     * @return list<IngestionTraceRecordResponse>|null
     */
    public function getRecords(): ?array
    {
        return $this->records ?? null;
    }
    /**
     * @param list<IngestionTraceRecordResponse>|null $records
     */
    public function setRecords(?array $records): self
    {
        $this->records = $records;

        return $this;
    }
}