<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class EnableTraceRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Stay on until switched off, at most the context's indefiniteMaxDays (then it closes by itself); minutes is ignored. Needs platform:function:trace:indefinite; never for http (400 TRACE_INDEFINITE_NOT_ALLOWED)
     *
     * @var bool|null
     */
    public ?bool $indefinite;
    /**
     * How long the window stays open, from 1 up to the context's maxMinutes. Required unless indefinite.
     *
     * @var int|null
     */
    public ?int $minutes;
    /**
     * Capture one invocation in N (1 to 1000). Default 1: all.
     *
     * @var int|null
     */
    public ?int $sampleRate;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'indefinite' => 'indefinite', 'minutes' => 'minutes', 'sampleRate' => 'sampleRate'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getDollarSchema(): ?string
    {
        return $this->dollarSchema ?? null;
    }
    /**
     * @param string|null $dollarSchema
     */
    public function setDollarSchema(?string $dollarSchema): self
    {
        $this->dollarSchema = $dollarSchema;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getIndefinite(): ?bool
    {
        return $this->indefinite ?? null;
    }
    /**
     * @param bool|null $indefinite
     */
    public function setIndefinite(?bool $indefinite): self
    {
        $this->indefinite = $indefinite;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getMinutes(): ?int
    {
        return $this->minutes ?? null;
    }
    /**
     * @param int|null $minutes
     */
    public function setMinutes(?int $minutes): self
    {
        $this->minutes = $minutes;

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