<?php

namespace Logres\Generated\Model;

class SyncDispatchPoolInputRequest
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
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * Messages per minute; omit for concurrency-only
     *
     * @var int|null
     */
    public ?int $rateLimit;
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
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRateLimit(): ?int
    {
        return $this->rateLimit ?? null;
    }
    /**
     * @param int|null $rateLimit
     */
    public function setRateLimit(?int $rateLimit): self
    {
        $this->rateLimit = $rateLimit;

        return $this;
    }
}