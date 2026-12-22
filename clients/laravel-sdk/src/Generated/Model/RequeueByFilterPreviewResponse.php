<?php

namespace Logres\Generated\Model;

class RequeueByFilterPreviewResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * count broken down by status
     *
     * @var iterable<string, int>|null
     */
    public ?iterable $byStatus;
    /**
     * COMPLETED jobs the filter matches that the caller can see. A requeue skips them; they are redriven only with redriveCompleted and confirmRedriveCompleted
     *
     * @var int|null
     */
    public ?int $completedCount;
    /**
     * Jobs the filter matches in the window that the caller can see
     *
     * @var int|null
     */
    public ?int $count;
    /**
     * How many of them a requeue would reset for this caller (not COMPLETED, not in flight); send it back as confirmCount
     *
     * @var int|null
     */
    public ?int $eligibleCount;
    /**
     * QUEUED or PROCESSING jobs the filter matches; a requeue never resets them
     *
     * @var int|null
     */
    public ?int $inFlightCount;
    /**
     * eligibleCount + completedCount: the confirmCount of a request that also redrives COMPLETED jobs
     *
     * @var int|null
     */
    public ?int $redriveEligibleCount;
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
     * @return iterable<string, int>|null
     */
    public function getByStatus(): ?iterable
    {
        return $this->byStatus ?? null;
    }
    /**
     * @param iterable<string, int>|null $byStatus
     */
    public function setByStatus(?iterable $byStatus): self
    {
        $this->byStatus = $byStatus;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getCompletedCount(): ?int
    {
        return $this->completedCount ?? null;
    }
    /**
     * @param int|null $completedCount
     */
    public function setCompletedCount(?int $completedCount): self
    {
        $this->completedCount = $completedCount;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getCount(): ?int
    {
        return $this->count ?? null;
    }
    /**
     * @param int|null $count
     */
    public function setCount(?int $count): self
    {
        $this->count = $count;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getEligibleCount(): ?int
    {
        return $this->eligibleCount ?? null;
    }
    /**
     * @param int|null $eligibleCount
     */
    public function setEligibleCount(?int $eligibleCount): self
    {
        $this->eligibleCount = $eligibleCount;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getInFlightCount(): ?int
    {
        return $this->inFlightCount ?? null;
    }
    /**
     * @param int|null $inFlightCount
     */
    public function setInFlightCount(?int $inFlightCount): self
    {
        $this->inFlightCount = $inFlightCount;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRedriveEligibleCount(): ?int
    {
        return $this->redriveEligibleCount ?? null;
    }
    /**
     * @param int|null $redriveEligibleCount
     */
    public function setRedriveEligibleCount(?int $redriveEligibleCount): self
    {
        $this->redriveEligibleCount = $redriveEligibleCount;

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