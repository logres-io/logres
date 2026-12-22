<?php

namespace Logres\Generated\Model;

class MailDeliveriesResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<MailDeliveryResponse>|null
     */
    public ?array $deliveries;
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
     * @return list<MailDeliveryResponse>|null
     */
    public function getDeliveries(): ?array
    {
        return $this->deliveries ?? null;
    }
    /**
     * @param list<MailDeliveryResponse>|null $deliveries
     */
    public function setDeliveries(?array $deliveries): self
    {
        $this->deliveries = $deliveries;

        return $this;
    }
}