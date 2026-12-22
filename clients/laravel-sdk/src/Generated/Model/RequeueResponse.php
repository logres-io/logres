<?php

namespace Logres\Generated\Model;

class RequeueResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * How many of them were COMPLETED jobs re-delivered (0 unless the request redrove)
     *
     * @var int|null
     */
    public ?int $redriven;
    /**
     * Jobs reset to PENDING (redriven COMPLETED jobs included)
     *
     * @var int|null
     */
    public ?int $requeued;
    /**
     * The skipped jobs, with the reason
     *
     * @var list<SkippedJobResponse>|null
     */
    public ?array $skipped;
    /**
     * COMPLETED jobs left alone because the redrive was not requested and confirmed
     *
     * @var int|null
     */
    public ?int $skippedCompleted;
    /**
     * QUEUED or PROCESSING jobs left alone
     *
     * @var int|null
     */
    public ?int $skippedInFlight;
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
    public function getRedriven(): ?int
    {
        return $this->redriven ?? null;
    }
    /**
     * @param int|null $redriven
     */
    public function setRedriven(?int $redriven): self
    {
        $this->redriven = $redriven;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRequeued(): ?int
    {
        return $this->requeued ?? null;
    }
    /**
     * @param int|null $requeued
     */
    public function setRequeued(?int $requeued): self
    {
        $this->requeued = $requeued;

        return $this;
    }
    /**
     * @return list<SkippedJobResponse>|null
     */
    public function getSkipped(): ?array
    {
        return $this->skipped ?? null;
    }
    /**
     * @param list<SkippedJobResponse>|null $skipped
     */
    public function setSkipped(?array $skipped): self
    {
        $this->skipped = $skipped;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSkippedCompleted(): ?int
    {
        return $this->skippedCompleted ?? null;
    }
    /**
     * @param int|null $skippedCompleted
     */
    public function setSkippedCompleted(?int $skippedCompleted): self
    {
        $this->skippedCompleted = $skippedCompleted;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSkippedInFlight(): ?int
    {
        return $this->skippedInFlight ?? null;
    }
    /**
     * @param int|null $skippedInFlight
     */
    public function setSkippedInFlight(?int $skippedInFlight): self
    {
        $this->skippedInFlight = $skippedInFlight;

        return $this;
    }
}