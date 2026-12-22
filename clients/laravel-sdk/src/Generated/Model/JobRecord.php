<?php

namespace Logres\Generated\Model;

class JobRecord
{
    /**
     * At most 100 characters
     *
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * The record's idempotency key within the ingestion, at most 100 characters (the runtime sends the sha256 hex of the record's source identity, 64): sending it again answers the job it made first, and of two records in one request with the same key the first makes the job
     *
     * @var string|null
     */
    public ?string $externalId;
    /**
     * Orders the jobs of a group within the target's mode; at most 200 characters
     *
     * @var string|null
     */
    public ?string $messageGroup;
    /**
     * The record, as text
     *
     * @var string|null
     */
    public ?string $payload;
    /**
     * Defaults to application/json; at most 100 characters
     *
     * @var string|null
     */
    public ?string $payloadContentType;
    /**
     * At most 500 characters
     *
     * @var string|null
     */
    public ?string $subject;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
     * @return string|null
     */
    public function getExternalId(): ?string
    {
        return $this->externalId ?? null;
    }
    /**
     * @param string|null $externalId
     */
    public function setExternalId(?string $externalId): self
    {
        $this->externalId = $externalId;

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
    public function getPayload(): ?string
    {
        return $this->payload ?? null;
    }
    /**
     * @param string|null $payload
     */
    public function setPayload(?string $payload): self
    {
        $this->payload = $payload;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPayloadContentType(): ?string
    {
        return $this->payloadContentType ?? null;
    }
    /**
     * @param string|null $payloadContentType
     */
    public function setPayloadContentType(?string $payloadContentType): self
    {
        $this->payloadContentType = $payloadContentType;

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