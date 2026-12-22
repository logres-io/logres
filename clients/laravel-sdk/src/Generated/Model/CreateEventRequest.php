<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateEventRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Causation ID - the event that caused this event
     *
     * @var string|null
     */
    public ?string $causationId;
    /**
     * Client ID (optional, defaults to caller's client)
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * Context data for filtering/searching
     *
     * @var list<ContextEntryDTO>|null
     */
    public ?array $contextData;
    /**
     * Correlation ID for request tracing
     *
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * Event payload data
     *
     * @var mixed|null
     */
    public $data;
    /**
     * Optional value deduplication: an event whose deduplicationId is already stored on an event of the same client and application (the event type's first segment) in the last 24 hours by default (LOGRES_EVENT_DEDUPLICATION_WINDOW) is not stored again; the response is then that event, with isDuplicate true. Empty means none. Set it only when the same business fact may be produced under different event ids.
     *
     * @var string|null
     */
    public ?string $deduplicationId;
    /**
     * Event type code (e.g., "orders:fulfillment:shipment:shipped")
     *
     * @var string|null
     */
    public ?string $eventType;
    /**
     * The event's id. A TSID id also gives the event its createdAt, so a request sent again with the same id is the same event: it is not stored twice and is answered with isDuplicate true. Absent: minted by the platform.
     *
     * @var string|null
     */
    public ?string $id;
    /**
     * Message group for FIFO ordering
     *
     * @var string|null
     */
    public ?string $messageGroup;
    /**
     * Event source URI: who produced the event. When absent or blank, stored as unknown
     *
     * @var string|null
     */
    public ?string $source;
    /**
     * Event subject (optional context)
     *
     * @var string|null
     */
    public ?string $subject;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'causationId' => 'causationId', 'clientId' => 'clientId', 'contextData' => 'contextData', 'correlationId' => 'correlationId', 'data' => 'data', 'deduplicationId' => 'deduplicationId', 'eventType' => 'eventType', 'id' => 'id', 'messageGroup' => 'messageGroup', 'source' => 'source', 'subject' => 'subject'];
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
    public function getCausationId(): ?string
    {
        return $this->causationId ?? null;
    }
    /**
     * @param string|null $causationId
     */
    public function setCausationId(?string $causationId): self
    {
        $this->causationId = $causationId;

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
     * @return list<ContextEntryDTO>|null
     */
    public function getContextData(): ?array
    {
        return $this->contextData ?? null;
    }
    /**
     * @param list<ContextEntryDTO>|null $contextData
     */
    public function setContextData(?array $contextData): self
    {
        $this->contextData = $contextData;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCorrelationId(): ?string
    {
        return $this->correlationId ?? null;
    }
    /**
     * @param string|null $correlationId
     */
    public function setCorrelationId(?string $correlationId): self
    {
        $this->correlationId = $correlationId;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getData()
    {
        return $this->data ?? null;
    }
    /**
     * @param mixed|null $data
     */
    public function setData($data): self
    {
        $this->data = $data;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDeduplicationId(): ?string
    {
        return $this->deduplicationId ?? null;
    }
    /**
     * @param string|null $deduplicationId
     */
    public function setDeduplicationId(?string $deduplicationId): self
    {
        $this->deduplicationId = $deduplicationId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEventType(): ?string
    {
        return $this->eventType ?? null;
    }
    /**
     * @param string|null $eventType
     */
    public function setEventType(?string $eventType): self
    {
        $this->eventType = $eventType;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMessageGroup(): ?string
    {
        return $this->messageGroup ?? null;
    }
    /**
     * @param string|null $messageGroup
     */
    public function setMessageGroup(?string $messageGroup): self
    {
        $this->messageGroup = $messageGroup;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source ?? null;
    }
    /**
     * @param string|null $source
     */
    public function setSource(?string $source): self
    {
        $this->source = $source;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubject(): ?string
    {
        return $this->subject ?? null;
    }
    /**
     * @param string|null $subject
     */
    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;

        return $this;
    }
}