<?php

namespace Logres\Generated\Model;

class EventFilterOptionsResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<EventFilterOption>|null
     */
    public ?array $applications;
    /**
     * @var list<EventFilterOption>|null
     */
    public ?array $eventTypes;
    /**
     * @var list<EventFilterOption>|null
     */
    public ?array $subdomains;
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
     * @return list<EventFilterOption>|null
     */
    public function getApplications(): ?array
    {
        return $this->applications ?? null;
    }
    /**
     * @param list<EventFilterOption>|null $applications
     */
    public function setApplications(?array $applications): self
    {
        $this->applications = $applications;

        return $this;
    }
    /**
     * @return list<EventFilterOption>|null
     */
    public function getEventTypes(): ?array
    {
        return $this->eventTypes ?? null;
    }
    /**
     * @param list<EventFilterOption>|null $eventTypes
     */
    public function setEventTypes(?array $eventTypes): self
    {
        $this->eventTypes = $eventTypes;

        return $this;
    }
    /**
     * @return list<EventFilterOption>|null
     */
    public function getSubdomains(): ?array
    {
        return $this->subdomains ?? null;
    }
    /**
     * @param list<EventFilterOption>|null $subdomains
     */
    public function setSubdomains(?array $subdomains): self
    {
        $this->subdomains = $subdomains;

        return $this;
    }
}