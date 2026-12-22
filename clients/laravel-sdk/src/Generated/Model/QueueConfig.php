<?php

namespace Logres\Generated\Model;

class QueueConfig
{
    /**
     * @var int|null
     */
    public ?int $connections;
    /**
     * @var string|null
     */
    public ?string $queueName;
    /**
     * @var string|null
     */
    public ?string $queueUri;
    /**
     * @var int|null
     */
    public ?int $visibilityTimeout;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getConnections(): ?int
    {
        return $this->connections ?? null;
    }
    /**
     * @param int|null $connections
     */
    public function setConnections(?int $connections): self
    {
        $this->connections = $connections;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getQueueName(): ?string
    {
        return $this->queueName ?? null;
    }
    /**
     * @param string|null $queueName
     */
    public function setQueueName(?string $queueName): self
    {
        $this->queueName = $queueName;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getQueueUri(): ?string
    {
        return $this->queueUri ?? null;
    }
    /**
     * @param string|null $queueUri
     */
    public function setQueueUri(?string $queueUri): self
    {
        $this->queueUri = $queueUri;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getVisibilityTimeout(): ?int
    {
        return $this->visibilityTimeout ?? null;
    }
    /**
     * @param int|null $visibilityTimeout
     */
    public function setVisibilityTimeout(?int $visibilityTimeout): self
    {
        $this->visibilityTimeout = $visibilityTimeout;

        return $this;
    }
}