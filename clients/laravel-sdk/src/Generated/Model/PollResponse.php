<?php

namespace Logres\Generated\Model;

class PollResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * When the platform read them
     *
     * @var \DateTime|null
     */
    public ?\DateTime $asOf;
    /**
     * Live versions only: every shared ingestion of a kind the runtime carries, and the polled ones whose lease it holds
     *
     * @var list<RuntimeIngestion>|null
     */
    public ?array $ingestions;
    /**
     * @var string|null
     */
    public ?string $leaseFor;
    /**
     * Pending test requests for kinds the runtime carries
     *
     * @var list<RuntimeTest>|null
     */
    public ?array $tests;
    /**
     * The open trace windows (hardStop in the future) of the ingestions listed above, for this runtime; absent when none. A windowId seen for the first time starts the runtime's own window of windowSecs, ending no later than hardStop; the same windowId again changes nothing; a different one replaces the window; an ingestion no longer listed has none.
     *
     * @var list<RuntimeTrace>|null
     */
    public ?array $traces;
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
     * @return \DateTime|null
     */
    public function getAsOf(): ?\DateTime
    {
        return $this->asOf ?? null;
    }
    /**
     * @param \DateTime|null $asOf
     */
    public function setAsOf(?\DateTime $asOf): self
    {
        $this->asOf = $asOf;

        return $this;
    }
    /**
     * @return list<RuntimeIngestion>|null
     */
    public function getIngestions(): ?array
    {
        return $this->ingestions ?? null;
    }
    /**
     * @param list<RuntimeIngestion>|null $ingestions
     */
    public function setIngestions(?array $ingestions): self
    {
        $this->ingestions = $ingestions;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLeaseFor(): ?string
    {
        return $this->leaseFor ?? null;
    }
    /**
     * @param string|null $leaseFor
     */
    public function setLeaseFor(?string $leaseFor): self
    {
        $this->leaseFor = $leaseFor;

        return $this;
    }
    /**
     * @return list<RuntimeTest>|null
     */
    public function getTests(): ?array
    {
        return $this->tests ?? null;
    }
    /**
     * @param list<RuntimeTest>|null $tests
     */
    public function setTests(?array $tests): self
    {
        $this->tests = $tests;

        return $this;
    }
    /**
     * @return list<RuntimeTrace>|null
     */
    public function getTraces(): ?array
    {
        return $this->traces ?? null;
    }
    /**
     * @param list<RuntimeTrace>|null $traces
     */
    public function setTraces(?array $traces): self
    {
        $this->traces = $traces;

        return $this;
    }
}