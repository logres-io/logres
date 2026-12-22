<?php

namespace Logres\Generated\Model;

class RequestSummary
{
    /**
     * @var bool|null
     */
    public ?bool $bearer;
    /**
     * @var list<string>|null
     */
    public ?array $headers;
    /**
     * @var bool|null
     */
    public ?bool $signature;
    /**
     * @var string|null
     */
    public ?string $signedBy;
    /**
     * @var string|null
     */
    public ?string $target;
    /**
     * @var string|null
     */
    public ?string $timestamp;
    /**
     * @var string|null
     */
    public ?string $unsignedReason;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return bool|null
     */
    public function getBearer(): ?bool
    {
        return $this->bearer ?? null;
    }
    /**
     * @param bool|null $bearer
     */
    public function setBearer(?bool $bearer): self
    {
        $this->bearer = $bearer;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getHeaders(): ?array
    {
        return $this->headers ?? null;
    }
    /**
     * @param list<string>|null $headers
     */
    public function setHeaders(?array $headers): self
    {
        $this->headers = $headers;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSignature(): ?bool
    {
        return $this->signature ?? null;
    }
    /**
     * @param bool|null $signature
     */
    public function setSignature(?bool $signature): self
    {
        $this->signature = $signature;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSignedBy(): ?string
    {
        return $this->signedBy ?? null;
    }
    /**
     * @param string|null $signedBy
     */
    public function setSignedBy(?string $signedBy): self
    {
        $this->signedBy = $signedBy;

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
     * @return string|null
     */
    public function getTimestamp(): ?string
    {
        return $this->timestamp ?? null;
    }
    /**
     * @param string|null $timestamp
     */
    public function setTimestamp(?string $timestamp): self
    {
        $this->timestamp = $timestamp;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUnsignedReason(): ?string
    {
        return $this->unsignedReason ?? null;
    }
    /**
     * @param string|null $unsignedReason
     */
    public function setUnsignedReason(?string $unsignedReason): self
    {
        $this->unsignedReason = $unsignedReason;

        return $this;
    }
}