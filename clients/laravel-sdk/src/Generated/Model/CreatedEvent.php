<?php

namespace Logres\Generated\Model;

class CreatedEvent
{
    /**
     * @var string|null
     */
    public ?string $causationId;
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
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var mixed|null
     */
    public $data;
    /**
     * @var string|null
     */
    public ?string $deduplicationId;
    /**
     * @var string|null
     */
    public ?string $eventType;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $messageGroup;
    /**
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
     * @var \DateTime|null
     */
    public ?\DateTime $time;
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
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt ?? null;
    }
    /**
     * @param \DateTime|null $createdAt
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;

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
     * @return \DateTime|null
     */
    public function getTime(): ?\DateTime
    {
        return $this->time ?? null;
    }
    /**
     * @param \DateTime|null $time
     */
    public function setTime(?\DateTime $time): self
    {
        $this->time = $time;

        return $this;
    }
}