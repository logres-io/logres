<?php

namespace Logres\Generated\Model;

class LimitsDTO
{
    /**
     * @var int|null
     */
    public ?int $maxBodyBytes;
    /**
     * @var int|null
     */
    public ?int $maxConcurrency;
    /**
     * @var int|null
     */
    public ?int $memoryMb;
    /**
     * @var int|null
     */
    public ?int $timeoutMs;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getMaxBodyBytes(): ?int
    {
        return $this->maxBodyBytes ?? null;
    }
    /**
     * @param int|null $maxBodyBytes
     */
    public function setMaxBodyBytes(?int $maxBodyBytes): self
    {
        $this->maxBodyBytes = $maxBodyBytes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getMaxConcurrency(): ?int
    {
        return $this->maxConcurrency ?? null;
    }
    /**
     * @param int|null $maxConcurrency
     */
    public function setMaxConcurrency(?int $maxConcurrency): self
    {
        $this->maxConcurrency = $maxConcurrency;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getMemoryMb(): ?int
    {
        return $this->memoryMb ?? null;
    }
    /**
     * @param int|null $memoryMb
     */
    public function setMemoryMb(?int $memoryMb): self
    {
        $this->memoryMb = $memoryMb;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getTimeoutMs(): ?int
    {
        return $this->timeoutMs ?? null;
    }
    /**
     * @param int|null $timeoutMs
     */
    public function setTimeoutMs(?int $timeoutMs): self
    {
        $this->timeoutMs = $timeoutMs;

        return $this;
    }
}