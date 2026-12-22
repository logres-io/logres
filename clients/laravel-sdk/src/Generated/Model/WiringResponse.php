<?php

namespace Logres\Generated\Model;

class WiringResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $dispatchPoolCode;
    /**
     * @var int|null
     */
    public ?int $schedulesCreated;
    /**
     * @var int|null
     */
    public ?int $schedulesDeleted;
    /**
     * @var int|null
     */
    public ?int $schedulesUpdated;
    /**
     * @var int|null
     */
    public ?int $subscriptionsCreated;
    /**
     * @var int|null
     */
    public ?int $subscriptionsDeleted;
    /**
     * @var int|null
     */
    public ?int $subscriptionsUpdated;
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
     * @return string|null
     */
    public function getDispatchPoolCode(): ?string
    {
        return $this->dispatchPoolCode ?? null;
    }
    /**
     * @param string|null $dispatchPoolCode
     */
    public function setDispatchPoolCode(?string $dispatchPoolCode): self
    {
        $this->dispatchPoolCode = $dispatchPoolCode;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSchedulesCreated(): ?int
    {
        return $this->schedulesCreated ?? null;
    }
    /**
     * @param int|null $schedulesCreated
     */
    public function setSchedulesCreated(?int $schedulesCreated): self
    {
        $this->schedulesCreated = $schedulesCreated;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSchedulesDeleted(): ?int
    {
        return $this->schedulesDeleted ?? null;
    }
    /**
     * @param int|null $schedulesDeleted
     */
    public function setSchedulesDeleted(?int $schedulesDeleted): self
    {
        $this->schedulesDeleted = $schedulesDeleted;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSchedulesUpdated(): ?int
    {
        return $this->schedulesUpdated ?? null;
    }
    /**
     * @param int|null $schedulesUpdated
     */
    public function setSchedulesUpdated(?int $schedulesUpdated): self
    {
        $this->schedulesUpdated = $schedulesUpdated;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSubscriptionsCreated(): ?int
    {
        return $this->subscriptionsCreated ?? null;
    }
    /**
     * @param int|null $subscriptionsCreated
     */
    public function setSubscriptionsCreated(?int $subscriptionsCreated): self
    {
        $this->subscriptionsCreated = $subscriptionsCreated;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSubscriptionsDeleted(): ?int
    {
        return $this->subscriptionsDeleted ?? null;
    }
    /**
     * @param int|null $subscriptionsDeleted
     */
    public function setSubscriptionsDeleted(?int $subscriptionsDeleted): self
    {
        $this->subscriptionsDeleted = $subscriptionsDeleted;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSubscriptionsUpdated(): ?int
    {
        return $this->subscriptionsUpdated ?? null;
    }
    /**
     * @param int|null $subscriptionsUpdated
     */
    public function setSubscriptionsUpdated(?int $subscriptionsUpdated): self
    {
        $this->subscriptionsUpdated = $subscriptionsUpdated;

        return $this;
    }
}