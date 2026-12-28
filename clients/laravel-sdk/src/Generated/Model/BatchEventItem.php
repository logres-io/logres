<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class BatchEventItem implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $causationId;
    /**
     * @var string|null
     */
    public ?string $clientCode;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var list<ContextEntryDTO>|null
     */
    public ?array $contextData;
    /**
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * @var mixed|null
     */
    public $data;
    /**
     * Optional value deduplication: an item whose deduplicationId is already stored on an event of the same client and application (the event type's first segment) in the last 24 hours by default (LOGRES_EVENT_DEDUPLICATION_WINDOW) is not stored again. Empty, or equal to the id (or to {type}-{id}), means none: the id is enough.
     *
     * @var string|null
     */
    public ?string $deduplicationId;
    /**
     * The event's id. A TSID id also gives the event its createdAt, so an item sent again with the same id is the same event and is not stored twice. Absent: minted by the platform.
     *
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $messageGroup;
    /**
     * Event source: who produced the event. When absent or blank, stored as unknown
     *
     * @var string|null
     */
    public ?string $source;
    /**
     * @var string|null
     */
    public ?string $specVersion;
    /**
     * @var string|null
     */
    public ?string $subject;
    /**
     * When the event occurred, RFC 3339 (e.g. 2026-11-09T10:15:02.481Z). Optional; absent means the ingest time. At most 5 minutes ahead of the platform's clock. It does not set createdAt, which is the id's time for a TSID id and the ingest time otherwise.
     *
     * @var string|null
     */
    public ?string $time;
    /**
     * @var string|null
     */
    public ?string $type;
    public function definedProperties(): array
    {
        return ['causationId' => 'causationId', 'clientCode' => 'clientCode', 'clientId' => 'clientId', 'contextData' => 'contextData', 'correlationId' => 'correlationId', 'data' => 'data', 'deduplicationId' => 'deduplicationId', 'id' => 'id', 'messageGroup' => 'messageGroup', 'source' => 'source', 'specVersion' => 'specVersion', 'subject' => 'subject', 'time' => 'time', 'type' => 'type'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
    public function getClientCode(): ?string
    {
        return $this->clientCode ?? null;
    }
    /**
     * @param string|null $clientCode
     */
    public function setClientCode(?string $clientCode): self
    {
        $this->clientCode = $clientCode;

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
    /**
     * @return string|null
     */
    public function getTime(): ?string
    {
        return $this->time ?? null;
    }
    /**
     * @param string|null $time
     */
    public function setTime(?string $time): self
    {
        $this->time = $time;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type ?? null;
    }
    /**
     * @param string|null $type
     */
    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }
}