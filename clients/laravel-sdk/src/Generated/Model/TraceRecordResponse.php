<?php

namespace Logres\Generated\Model;

class TraceRecordResponse
{
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $at;
    /**
     * @var bool|null
     */
    public ?bool $bodiesRedacted;
    /**
     * @var string|null
     */
    public ?string $context;
    /**
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * The record's data. For kind http: request, response, durationMs, outcome. For kind outbound (a call the function made): client, request (with url), response, durationMs, attempt, failure.
     *
     * @var mixed|null
     */
    public $data;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $invocationId;
    /**
     * @var string|null
     */
    public ?string $kind;
    /**
     * @var string|null
     */
    public ?string $level;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * Sensitive parts withheld (no platform:function:trace:view-bodies): an http record keeps only method, path without query, status, duration, outcome and body sizes; a log record its metadata (message empty, no data); a trace record its message (no data)
     *
     * @var bool|null
     */
    public ?bool $redacted;
    /**
     * @var string|null
     */
    public ?string $reference;
    /**
     * @var string|null
     */
    public ?string $runnerId;
    /**
     * @var int|null
     */
    public ?int $version;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return \DateTime|null
     */
    public function getAt(): ?\DateTime
    {
        return $this->at ?? null;
    }
    /**
     * @param \DateTime|null $at
     */
    public function setAt(?\DateTime $at): self
    {
        $this->at = $at;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getBodiesRedacted(): ?bool
    {
        return $this->bodiesRedacted ?? null;
    }
    /**
     * @param bool|null $bodiesRedacted
     */
    public function setBodiesRedacted(?bool $bodiesRedacted): self
    {
        $this->bodiesRedacted = $bodiesRedacted;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getContext(): ?string
    {
        return $this->context ?? null;
    }
    /**
     * @param string|null $context
     */
    public function setContext(?string $context): self
    {
        $this->context = $context;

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
    public function getInvocationId(): ?string
    {
        return $this->invocationId ?? null;
    }
    /**
     * @param string|null $invocationId
     */
    public function setInvocationId(?string $invocationId): self
    {
        $this->invocationId = $invocationId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getKind(): ?string
    {
        return $this->kind ?? null;
    }
    /**
     * @param string|null $kind
     */
    public function setKind(?string $kind): self
    {
        $this->kind = $kind;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLevel(): ?string
    {
        return $this->level ?? null;
    }
    /**
     * @param string|null $level
     */
    public function setLevel(?string $level): self
    {
        $this->level = $level;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message ?? null;
    }
    /**
     * @param string|null $message
     */
    public function setMessage(?string $message): self
    {
        $this->message = $message;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRedacted(): ?bool
    {
        return $this->redacted ?? null;
    }
    /**
     * @param bool|null $redacted
     */
    public function setRedacted(?bool $redacted): self
    {
        $this->redacted = $redacted;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->reference ?? null;
    }
    /**
     * @param string|null $reference
     */
    public function setReference(?string $reference): self
    {
        $this->reference = $reference;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRunnerId(): ?string
    {
        return $this->runnerId ?? null;
    }
    /**
     * @param string|null $runnerId
     */
    public function setRunnerId(?string $runnerId): self
    {
        $this->runnerId = $runnerId;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version ?? null;
    }
    /**
     * @param int|null $version
     */
    public function setVersion(?int $version): self
    {
        $this->version = $version;

        return $this;
    }
}