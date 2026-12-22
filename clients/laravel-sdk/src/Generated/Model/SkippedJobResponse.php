<?php

namespace Logres\Generated\Model;

class SkippedJobResponse
{
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * IN_FLIGHT: QUEUED or PROCESSING, never reset. COMPLETED_REDRIVE_NOT_CONFIRMED: completed jobs are redriven only with redriveCompleted and confirmRedriveCompleted.
     *
     * @var string|null
     */
    public ?string $reason;
    /**
     * @var string|null
     */
    public ?string $status;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason ?? null;
    }
    /**
     * @param string|null $reason
     */
    public function setReason(?string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }
    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }
}