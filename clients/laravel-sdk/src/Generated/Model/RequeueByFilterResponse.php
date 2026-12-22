<?php

namespace Logres\Generated\Model;

class RequeueByFilterResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * How many of them were COMPLETED jobs re-delivered
     *
     * @var int|null
     */
    public ?int $redriven;
    /**
     * Eligible jobs still matching after the run; run again to continue
     *
     * @var int|null
     */
    public ?int $remaining;
    /**
     * Jobs reset to PENDING (redriven COMPLETED jobs included)
     *
     * @var int|null
     */
    public ?int $requeued;
    /**
     * COMPLETED matches left alone because the redrive was not requested and confirmed
     *
     * @var int|null
     */
    public ?int $skippedCompleted;
    /**
     * QUEUED or PROCESSING matches left alone (never reset)
     *
     * @var int|null
     */
    public ?int $skippedInFlight;
    /**
     * The run stopped at its limit (or at confirmCount) with eligible jobs left
     *
     * @var bool|null
     */
    public ?bool $truncated;
    /**
     * @var WindowResponse|null
     */
    public ?WindowResponse $window;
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
    public function getRemaining(): ?int
    {
        return $this->remaining ?? null;
    }
    /**
     * @param int|null $remaining
     */
    public function setRemaining(?int $remaining): self
    {
        $this->remaining = $remaining;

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
    /**
     * @return bool|null
     */
    public function getTruncated(): ?bool
    {
        return $this->truncated ?? null;
    }
    /**
     * @param bool|null $truncated
     */
    public function setTruncated(?bool $truncated): self
    {
        $this->truncated = $truncated;

        return $this;
    }
    /**
     * @return WindowResponse|null
     */
    public function getWindow(): ?\Logres\Generated\Model\WindowResponse
    {
        return $this->window ?? null;
    }
    /**
     * @param WindowResponse|null $window
     */
    public function setWindow(?\Logres\Generated\Model\WindowResponse $window): self
    {
        $this->window = $window;

        return $this;
    }
}