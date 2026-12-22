<?php

namespace Logres\Generated\Model;

class PoolConfig
{
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var int|null
     */
    public ?int $concurrency;
    /**
     * @var int|null
     */
    public ?int $rateLimitPerMinute;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
     * @return int|null
     */
    public function getConcurrency(): ?int
    {
        return $this->concurrency ?? null;
    }
    /**
     * @param int|null $concurrency
     */
    public function setConcurrency(?int $concurrency): self
    {
        $this->concurrency = $concurrency;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRateLimitPerMinute(): ?int
    {
        return $this->rateLimitPerMinute ?? null;
    }
    /**
     * @param int|null $rateLimitPerMinute
     */
    public function setRateLimitPerMinute(?int $rateLimitPerMinute): self
    {
        $this->rateLimitPerMinute = $rateLimitPerMinute;

        return $this;
    }
}