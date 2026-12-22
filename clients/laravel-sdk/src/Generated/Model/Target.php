<?php

namespace Logres\Generated\Model;

class Target
{
    /**
     * @var int|null
     */
    public ?int $batchSize;
    /**
     * A dispatch job's code, application:subdomain:aggregate:action; for an EVENT target, the code of an existing event type
     *
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $connection;
    /**
     * DISPATCH_JOB only: deliver the record as it is, with its own content type, instead of the platform envelope
     *
     * @var bool|null
     */
    public ?bool $dataOnly;
    /**
     * What each record becomes; DISPATCH_JOB when absent
     *
     * @var string|null
     */
    public ?string $kind;
    /**
     * Not for an EVENT target
     *
     * @var string|null
     */
    public ?string $mode;
    /**
     * Not for an EVENT target
     *
     * @var string|null
     */
    public ?string $pool;
    /**
     * @var string|null
     */
    public ?string $serviceAccount;
    /**
     * The delivery URL. May be left out only when the source names a config entry whose value gives it (exactly one of the two). Not for an EVENT target
     *
     * @var string|null
     */
    public ?string $targetUrl;
    /**
     * EVENT only: deliver a record that is not JSON as {contentType, body}. Required unless the records are known to be JSON
     *
     * @var bool|null
     */
    public ?bool $wrapNonJson;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getBatchSize(): ?int
    {
        return $this->batchSize ?? null;
    }
    /**
     * @param int|null $batchSize
     */
    public function setBatchSize(?int $batchSize): self
    {
        $this->batchSize = $batchSize;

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
    public function getConnection(): ?string
    {
        return $this->connection ?? null;
    }
    /**
     * @param string|null $connection
     */
    public function setConnection(?string $connection): self
    {
        $this->connection = $connection;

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
    public function getPool(): ?string
    {
        return $this->pool ?? null;
    }
    /**
     * @param string|null $pool
     */
    public function setPool(?string $pool): self
    {
        $this->pool = $pool;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getServiceAccount(): ?string
    {
        return $this->serviceAccount ?? null;
    }
    /**
     * @param string|null $serviceAccount
     */
    public function setServiceAccount(?string $serviceAccount): self
    {
        $this->serviceAccount = $serviceAccount;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTargetUrl(): ?string
    {
        return $this->targetUrl ?? null;
    }
    /**
     * @param string|null $targetUrl
     */
    public function setTargetUrl(?string $targetUrl): self
    {
        $this->targetUrl = $targetUrl;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getWrapNonJson(): ?bool
    {
        return $this->wrapNonJson ?? null;
    }
    /**
     * @param bool|null $wrapNonJson
     */
    public function setWrapNonJson(?bool $wrapNonJson): self
    {
        $this->wrapNonJson = $wrapNonJson;

        return $this;
    }
}