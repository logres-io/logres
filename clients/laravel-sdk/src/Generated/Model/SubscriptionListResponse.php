<?php

namespace Logres\Generated\Model;

class SubscriptionListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<SubscriptionResponse>|null
     */
    public ?array $subscriptions;
    /**
     * @var int|null
     */
    public ?int $total;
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
     * @return list<SubscriptionResponse>|null
     */
    public function getSubscriptions(): ?array
    {
        return $this->subscriptions ?? null;
    }
    /**
     * @param list<SubscriptionResponse>|null $subscriptions
     */
    public function setSubscriptions(?array $subscriptions): self
    {
        $this->subscriptions = $subscriptions;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getTotal(): ?int
    {
        return $this->total ?? null;
    }
    /**
     * @param int|null $total
     */
    public function setTotal(?int $total): self
    {
        $this->total = $total;

        return $this;
    }
}