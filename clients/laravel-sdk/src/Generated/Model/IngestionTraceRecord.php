<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class IngestionTraceRecord implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Unix milliseconds, the runtime's clock
     *
     * @var int|null
     */
    public ?int $at;
    /**
     * Shared by the records of one capture
     *
     * @var string|null
     */
    public ?string $captureId;
    /**
     * Cut to a stub over 80 KiB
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
    public ?string $ingestionId;
    /**
     * poll, exchange, http or error
     *
     * @var string|null
     */
    public ?string $kind;
    /**
     * info, warn or error
     *
     * @var string|null
     */
    public ?string $level;
    /**
     * One line; cut to 1000 characters
     *
     * @var string|null
     */
    public ?string $message;
    /**
     * @var int|null
     */
    public ?int $version;
    /**
     * @var string|null
     */
    public ?string $windowId;
    public function definedProperties(): array
    {
        return ['at' => 'at', 'captureId' => 'captureId', 'data' => 'data', 'id' => 'id', 'ingestionId' => 'ingestionId', 'kind' => 'kind', 'level' => 'level', 'message' => 'message', 'version' => 'version', 'windowId' => 'windowId'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getAt(): ?int
    {
        return $this->at ?? null;
    }
    /**
     * @param int|null $at
     */
    public function setAt(?int $at): self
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
    public function getIngestionId(): ?string
    {
        return $this->ingestionId ?? null;
    }
    /**
     * @param string|null $ingestionId
     */
    public function setIngestionId(?string $ingestionId): self
    {
        $this->ingestionId = $ingestionId;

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