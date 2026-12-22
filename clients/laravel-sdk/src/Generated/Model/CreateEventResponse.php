<?php

namespace Logres\Generated\Model;

class CreateEventResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Number of dispatch jobs created for matching subscriptions
     *
     * @var int|null
     */
    public ?int $dispatchJobCount;
    /**
     * @var CreatedEvent|null
     */
    public ?CreatedEvent $event;
    /**
     * True when nothing was stored: the same event (its id) was already stored, or an event with its deduplicationId, which is the event answered
     *
     * @var bool|null
     */
    public ?bool $isDuplicate;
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
     * @return int|null
     */
    public function getDispatchJobCount(): ?int
    {
        return $this->dispatchJobCount ?? null;
    }
    /**
     * @param int|null $dispatchJobCount
     */
    public function setDispatchJobCount(?int $dispatchJobCount): self
    {
        $this->dispatchJobCount = $dispatchJobCount;

        return $this;
    }
    /**
     * @return CreatedEvent|null
     */
    public function getEvent(): ?\Logres\Generated\Model\CreatedEvent
    {
        return $this->event ?? null;
    }
    /**
     * @param CreatedEvent|null $event
     */
    public function setEvent(?\Logres\Generated\Model\CreatedEvent $event): self
    {
        $this->event = $event;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getIsDuplicate(): ?bool
    {
        return $this->isDuplicate ?? null;
    }
    /**
     * @param bool|null $isDuplicate
     */
    public function setIsDuplicate(?bool $isDuplicate): self
    {
        $this->isDuplicate = $isDuplicate;

        return $this;
    }
}