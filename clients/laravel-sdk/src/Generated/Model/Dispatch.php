<?php

namespace Logres\Generated\Model;

class Dispatch
{
    /**
     * @var string|null
     */
    public ?string $causationId;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $contentType;
    /**
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * @var bool|null
     */
    public ?bool $dataOnly;
    /**
     * @var string|null
     */
    public ?string $descriptor;
    /**
     * @var int|null
     */
    public ?int $maxRetries;
    /**
     * @var string|null
     */
    public ?string $messageGroup;
    /**
     * @var list<KV>|null
     */
    public ?array $metadata;
    /**
     * @var string|null
     */
    public ?string $mode;
    /**
     * @var string|null
     */
    public ?string $path;
    /**
     * @var string|null
     */
    public ?string $subject;
    /**
     * @var string|null
     */
    public ?string $target;
    /**
     * @var int|null
     */
    public ?int $timeoutSeconds;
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
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getContentType(): ?string
    {
        return $this->contentType ?? null;
    }
    /**
     * @param string|null $contentType
     */
    public function setContentType(?string $contentType): self
    {
        $this->contentType = $contentType;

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
     * @return bool|null
     */
    public function getDataOnly(): ?bool
    {
        return $this->dataOnly ?? null;
    }
    /**
     * @param bool|null $dataOnly
     */
    public function setDataOnly(?bool $dataOnly): self
    {
        $this->dataOnly = $dataOnly;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDescriptor(): ?string
    {
        return $this->descriptor ?? null;
    }
    /**
     * @param string|null $descriptor
     */
    public function setDescriptor(?string $descriptor): self
    {
        $this->descriptor = $descriptor;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getMaxRetries(): ?int
    {
        return $this->maxRetries ?? null;
    }
    /**
     * @param int|null $maxRetries
     */
    public function setMaxRetries(?int $maxRetries): self
    {
        $this->maxRetries = $maxRetries;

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
     * @return list<KV>|null
     */
    public function getMetadata(): ?array
    {
        return $this->metadata ?? null;
    }
    /**
     * @param list<KV>|null $metadata
     */
    public function setMetadata(?array $metadata): self
    {
        $this->metadata = $metadata;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMode(): ?string
    {
        return $this->mode ?? null;
    }
    /**
     * @param string|null $mode
     */
    public function setMode(?string $mode): self
    {
        $this->mode = $mode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPath(): ?string
    {
        return $this->path ?? null;
    }
    /**
     * @param string|null $path
     */
    public function setPath(?string $path): self
    {
        $this->path = $path;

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
    public function getTarget(): ?string
    {
        return $this->target ?? null;
    }
    /**
     * @param string|null $target
     */
    public function setTarget(?string $target): self
    {
        $this->target = $target;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getTimeoutSeconds(): ?int
    {
        return $this->timeoutSeconds ?? null;
    }
    /**
     * @param int|null $timeoutSeconds
     */
    public function setTimeoutSeconds(?int $timeoutSeconds): self
    {
        $this->timeoutSeconds = $timeoutSeconds;

        return $this;
    }
}