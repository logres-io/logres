<?php

namespace Logres\Generated\Model;

class EventTypeBindingDTO
{
    /**
     * @var string|null
     */
    public ?string $eventTypeCode;
    /**
     * @var string|null
     */
    public ?string $eventTypeId;
    /**
     * Not supported. Must be absent or empty; a non-empty filter is refused with 400 FILTER_NOT_SUPPORTED (filters were never applied: a binding receives every event of its type).
     *
     * @var string|null
     */
    public ?string $filter;
    /**
     * @var string|null
     */
    public ?string $specVersion;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getEventTypeCode(): ?string
    {
        return $this->eventTypeCode ?? null;
    }
    /**
     * @param string|null $eventTypeCode
     */
    public function setEventTypeCode(?string $eventTypeCode): self
    {
        $this->eventTypeCode = $eventTypeCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEventTypeId(): ?string
    {
        return $this->eventTypeId ?? null;
    }
    /**
     * @param string|null $eventTypeId
     */
    public function setEventTypeId(?string $eventTypeId): self
    {
        $this->eventTypeId = $eventTypeId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getFilter(): ?string
    {
        return $this->filter ?? null;
    }
    /**
     * @param string|null $filter
     */
    public function setFilter(?string $filter): self
    {
        $this->filter = $filter;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSpecVersion(): ?string
    {
        return $this->specVersion ?? null;
    }
    /**
     * @param string|null $specVersion
     */
    public function setSpecVersion(?string $specVersion): self
    {
        $this->specVersion = $specVersion;

        return $this;
    }
}