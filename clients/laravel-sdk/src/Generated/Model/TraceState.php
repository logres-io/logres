<?php

namespace Logres\Generated\Model;

class TraceState
{
    /**
     * @var string|null
     */
    public ?string $context;
    /**
     * @var int|null
     */
    public ?int $enabledUntilMs;
    /**
     * @var int|null
     */
    public ?int $sampleRate;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
     * @return int|null
     */
    public function getEnabledUntilMs(): ?int
    {
        return $this->enabledUntilMs ?? null;
    }
    /**
     * @param int|null $enabledUntilMs
     */
    public function setEnabledUntilMs(?int $enabledUntilMs): self
    {
        $this->enabledUntilMs = $enabledUntilMs;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSampleRate(): ?int
    {
        return $this->sampleRate ?? null;
    }
    /**
     * @param int|null $sampleRate
     */
    public function setSampleRate(?int $sampleRate): self
    {
        $this->sampleRate = $sampleRate;

        return $this;
    }
}