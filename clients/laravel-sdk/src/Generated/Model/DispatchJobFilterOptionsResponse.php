<?php

namespace Logres\Generated\Model;

class DispatchJobFilterOptionsResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<string>|null
     */
    public ?array $clientIds;
    /**
     * @var list<string>|null
     */
    public ?array $codes;
    /**
     * @var list<string>|null
     */
    public ?array $dispatchPoolIds;
    /**
     * @var list<string>|null
     */
    public ?array $eventTypes;
    /**
     * @var list<string>|null
     */
    public ?array $kinds;
    /**
     * @var list<string>|null
     */
    public ?array $statuses;
    /**
     * @var list<string>|null
     */
    public ?array $subscriptionIds;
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
     * @return list<string>|null
     */
    public function getClientIds(): ?array
    {
        return $this->clientIds ?? null;
    }
    /**
     * @param list<string>|null $clientIds
     */
    public function setClientIds(?array $clientIds): self
    {
        $this->clientIds = $clientIds;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getCodes(): ?array
    {
        return $this->codes ?? null;
    }
    /**
     * @param list<string>|null $codes
     */
    public function setCodes(?array $codes): self
    {
        $this->codes = $codes;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getDispatchPoolIds(): ?array
    {
        return $this->dispatchPoolIds ?? null;
    }
    /**
     * @param list<string>|null $dispatchPoolIds
     */
    public function setDispatchPoolIds(?array $dispatchPoolIds): self
    {
        $this->dispatchPoolIds = $dispatchPoolIds;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getEventTypes(): ?array
    {
        return $this->eventTypes ?? null;
    }
    /**
     * @param list<string>|null $eventTypes
     */
    public function setEventTypes(?array $eventTypes): self
    {
        $this->eventTypes = $eventTypes;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getKinds(): ?array
    {
        return $this->kinds ?? null;
    }
    /**
     * @param list<string>|null $kinds
     */
    public function setKinds(?array $kinds): self
    {
        $this->kinds = $kinds;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getStatuses(): ?array
    {
        return $this->statuses ?? null;
    }
    /**
     * @param list<string>|null $statuses
     */
    public function setStatuses(?array $statuses): self
    {
        $this->statuses = $statuses;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getSubscriptionIds(): ?array
    {
        return $this->subscriptionIds ?? null;
    }
    /**
     * @param list<string>|null $subscriptionIds
     */
    public function setSubscriptionIds(?array $subscriptionIds): self
    {
        $this->subscriptionIds = $subscriptionIds;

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