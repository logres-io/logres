<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class ExchangeWindow implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $completed;
    /**
     * @var int|null
     */
    public ?int $dispatchJobs;
    /**
     * @var int|null
     */
    public ?int $failed;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $from;
    /**
     * @var string|null
     */
    public ?string $ingestionId;
    /**
     * When the last poll in the window ended
     *
     * @var \DateTime|null
     */
    public ?\DateTime $lastPollAt;
    /**
     * Polls finished in the window, empty ones included
     *
     * @var int|null
     */
    public ?int $polls;
    /**
     * @var int|null
     */
    public ?int $records;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $to;
    public function definedProperties(): array
    {
        return ['completed' => 'completed', 'dispatchJobs' => 'dispatchJobs', 'failed' => 'failed', 'from' => 'from', 'ingestionId' => 'ingestionId', 'lastPollAt' => 'lastPollAt', 'polls' => 'polls', 'records' => 'records', 'to' => 'to'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getCompleted(): ?int
    {
        return $this->completed ?? null;
    }
    /**
     * @param int|null $completed
     */
    public function setCompleted(?int $completed): self
    {
        $this->completed = $completed;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getDispatchJobs(): ?int
    {
        return $this->dispatchJobs ?? null;
    }
    /**
     * @param int|null $dispatchJobs
     */
    public function setDispatchJobs(?int $dispatchJobs): self
    {
        $this->dispatchJobs = $dispatchJobs;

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
     * @return \DateTime|null
     */
    public function getFrom(): ?\DateTime
    {
        return $this->from ?? null;
    }
    /**
     * @param \DateTime|null $from
     */
    public function setFrom(?\DateTime $from): self
    {
        $this->from = $from;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIngestionId(): ?string
    {
        return $this->ingestionId ?? null;
    }
    /**
     * @param string|null $ingestionId
     */
    public function setIngestionId(?string $ingestionId): self
    {
        $this->ingestionId = $ingestionId;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getLastPollAt(): ?\DateTime
    {
        return $this->lastPollAt ?? null;
    }
    /**
     * @param \DateTime|null $lastPollAt
     */
    public function setLastPollAt(?\DateTime $lastPollAt): self
    {
        $this->lastPollAt = $lastPollAt;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPolls(): ?int
    {
        return $this->polls ?? null;
    }
    /**
     * @param int|null $polls
     */
    public function setPolls(?int $polls): self
    {
        $this->polls = $polls;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRecords(): ?int
    {
        return $this->records ?? null;
    }
    /**
     * @param int|null $records
     */
    public function setRecords(?int $records): self
    {
        $this->records = $records;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getTo(): ?\DateTime
    {
        return $this->to ?? null;
    }
    /**
     * @param \DateTime|null $to
     */
    public function setTo(?\DateTime $to): self
    {
        $this->to = $to;

        return $this;
    }
}