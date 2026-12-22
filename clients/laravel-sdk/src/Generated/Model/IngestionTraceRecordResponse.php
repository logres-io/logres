<?php

namespace Logres\Generated\Model;

class IngestionTraceRecordResponse
{
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $at;
    /**
     * Shared by the records of one capture: a poll cycle or one exchange
     *
     * @var string|null
     */
    public ?string $captureId;
    /**
     * The record's data, by kind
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
     * Sensitive parts withheld (no platform:ingestion:trace:view-bodies): an http record keeps the client, method, URL path, status, sizes, duration, attempt and failure; an exchange record its counts and outcome; a poll record all but its error; an error record nothing in data. The message of an http, exchange or error record is then rebuilt from what stays.
     *
     * @var bool|null
     */
    public ?bool $redacted;
    /**
     * @var string|null
     */
    public ?string $runtimeId;
    /**
     * @var int|null
     */
    public ?int $version;
    /**
     * @var string|null
     */
    public ?string $windowId;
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
     * @return string|null
     */
    public function getCaptureId(): ?string
    {
        return $this->captureId ?? null;
    }
    /**
     * @param string|null $captureId
     */
    public function setCaptureId(?string $captureId): self
    {
        $this->captureId = $captureId;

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
    public function getRuntimeId(): ?string
    {
        return $this->runtimeId ?? null;
    }
    /**
     * @param string|null $runtimeId
     */
    public function setRuntimeId(?string $runtimeId): self
    {
        $this->runtimeId = $runtimeId;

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
    /**
     * @return string|null
     */
    public function getWindowId(): ?string
    {
        return $this->windowId ?? null;
    }
    /**
     * @param string|null $windowId
     */
    public function setWindowId(?string $windowId): self
    {
        $this->windowId = $windowId;

        return $this;
    }
}