<?php

namespace Logres\Generated\Model;

class CreateJobsResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Jobs or events made by this request; records answered with an existing one are not counted
     *
     * @var int|null
     */
    public ?int $created;
    /**
     * What the ingestion's target makes of a record; results[].id is a dispatch job's id or an event's
     *
     * @var string|null
     */
    public ?string $kind;
    /**
     * @var list<JobResult>|null
     */
    public ?array $results;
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
     * @return string|null
     */
    public function getKind(): ?string
    {
        return $this->kind ?? null;
    }
    /**
     * @param string|null $kind
     */
    public function setKind(?string $kind): self
    {
        $this->kind = $kind;

        return $this;
    }
    /**
     * @return list<JobResult>|null
     */
    public function getResults(): ?array
    {
        return $this->results ?? null;
    }
    /**
     * @param list<JobResult>|null $results
     */
    public function setResults(?array $results): self
    {
        $this->results = $results;

        return $this;
    }
}