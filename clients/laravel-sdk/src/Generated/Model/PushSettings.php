<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class PushSettings implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Largest push data, in bytes (default 16,384; at most 65,536)
     *
     * @var int|null
     */
    public ?int $maxDataBytes;
    /**
     * Open streams that listen to the application's topics (default 20,000)
     *
     * @var int|null
     */
    public ?int $maxStreams;
    /**
     * Ingest answers 429 for the application until unpaused; open streams stay connected
     *
     * @var bool|null
     */
    public ?bool $paused;
    /**
     * Burst of the publish rate (default 2,000; at least the rate)
     *
     * @var int|null
     */
    public ?int $publishBurst;
    /**
     * Pushes per second per gateway task (default 500)
     *
     * @var int|null
     */
    public ?int $publishRate;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'maxDataBytes' => 'maxDataBytes', 'maxStreams' => 'maxStreams', 'paused' => 'paused', 'publishBurst' => 'publishBurst', 'publishRate' => 'publishRate'];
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
     * @return int|null
     */
    public function getMaxDataBytes(): ?int
    {
        return $this->maxDataBytes ?? null;
    }
    /**
     * @param int|null $maxDataBytes
     */
    public function setMaxDataBytes(?int $maxDataBytes): self
    {
        $this->maxDataBytes = $maxDataBytes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getMaxStreams(): ?int
    {
        return $this->maxStreams ?? null;
    }
    /**
     * @param int|null $maxStreams
     */
    public function setMaxStreams(?int $maxStreams): self
    {
        $this->maxStreams = $maxStreams;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getPaused(): ?bool
    {
        return $this->paused ?? null;
    }
    /**
     * @param bool|null $paused
     */
    public function setPaused(?bool $paused): self
    {
        $this->paused = $paused;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPublishBurst(): ?int
    {
        return $this->publishBurst ?? null;
    }
    /**
     * @param int|null $publishBurst
     */
    public function setPublishBurst(?int $publishBurst): self
    {
        $this->publishBurst = $publishBurst;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPublishRate(): ?int
    {
        return $this->publishRate ?? null;
    }
    /**
     * @param int|null $publishRate
     */
    public function setPublishRate(?int $publishRate): self
    {
        $this->publishRate = $publishRate;

        return $this;
    }
}