<?php

namespace Logres\Generated\Model;

class RouterConfig
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<PoolConfig>|null
     */
    public ?array $processingPools;
    /**
     * @var list<QueueConfig>|null
     */
    public ?array $queues;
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
     * @return list<PoolConfig>|null
     */
    public function getProcessingPools(): ?array
    {
        return $this->processingPools ?? null;
    }
    /**
     * @param list<PoolConfig>|null $processingPools
     */
    public function setProcessingPools(?array $processingPools): self
    {
        $this->processingPools = $processingPools;

        return $this;
    }
    /**
     * @return list<QueueConfig>|null
     */
    public function getQueues(): ?array
    {
        return $this->queues ?? null;
    }
    /**
     * @param list<QueueConfig>|null $queues
     */
    public function setQueues(?array $queues): self
    {
        $this->queues = $queues;

        return $this;
    }
}