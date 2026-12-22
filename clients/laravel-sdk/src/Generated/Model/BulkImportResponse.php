<?php

namespace Logres\Generated\Model;

class BulkImportResponse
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
    public ?int $created;
    /**
     * @var int|null
     */
    public ?int $failed;
    /**
     * @var list<BulkImportResult>|null
     */
    public ?array $results;
    /**
     * @var int|null
     */
    public ?int $skipped;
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
    public function getFailed(): ?int
    {
        return $this->failed ?? null;
    }
    /**
     * @param int|null $failed
     */
    public function setFailed(?int $failed): self
    {
        $this->failed = $failed;

        return $this;
    }
    /**
     * @return list<BulkImportResult>|null
     */
    public function getResults(): ?array
    {
        return $this->results ?? null;
    }
    /**
     * @param list<BulkImportResult>|null $results
     */
    public function setResults(?array $results): self
    {
        $this->results = $results;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSkipped(): ?int
    {
        return $this->skipped ?? null;
    }
    /**
     * @param int|null $skipped
     */
    public function setSkipped(?int $skipped): self
    {
        $this->skipped = $skipped;

        return $this;
    }
}