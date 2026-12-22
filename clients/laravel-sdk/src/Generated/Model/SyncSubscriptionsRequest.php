<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SyncSubscriptionsRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var list<SyncSubscriptionInputRequest>|null
     */
    public ?array $subscriptions;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientId' => 'clientId', 'subscriptions' => 'subscriptions'];
    }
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
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

        return $this;
    }
    /**
     * @return list<SyncSubscriptionInputRequest>|null
     */
    public function getSubscriptions(): ?array
    {
        return $this->subscriptions ?? null;
    }
    /**
     * @param list<SyncSubscriptionInputRequest>|null $subscriptions
     */
    public function setSubscriptions(?array $subscriptions): self
    {
        $this->subscriptions = $subscriptions;

        return $this;
    }
}