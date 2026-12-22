<?php

namespace Logres\Generated\Model;

class PushSettingsResponseEffectiveStruct
{
    /**
     * @var int|null
     */
    public ?int $maxDataBytes;
    /**
     * @var int|null
     */
    public ?int $maxStreams;
    /**
     * @var int|null
     */
    public ?int $publishBurst;
    /**
     * @var int|null
     */
    public ?int $publishRate;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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