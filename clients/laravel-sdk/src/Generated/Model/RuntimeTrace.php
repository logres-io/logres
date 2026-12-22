<?php

namespace Logres\Generated\Model;

class RuntimeTrace
{
    /**
     * The runtime never captures past this, and the platform refuses records dated after it (plus a short grace)
     *
     * @var \DateTime|null
     */
    public ?\DateTime $hardStop;
    /**
     * @var string|null
     */
    public ?string $ingestionId;
    /**
     * The runtime starts a capture of this ingestion at most this often
     *
     * @var int|null
     */
    public ?int $sampleEverySecs;
    /**
     * A new id every time tracing is switched on
     *
     * @var string|null
     */
    public ?string $windowId;
    /**
     * How long the runtime captures, counted from when it first sees this windowId
     *
     * @var int|null
     */
    public ?int $windowSecs;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return \DateTime|null
     */
    public function getHardStop(): ?\DateTime
    {
        return $this->hardStop ?? null;
    }
    /**
     * @param \DateTime|null $hardStop
     */
    public function setHardStop(?\DateTime $hardStop): self
    {
        $this->hardStop = $hardStop;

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
     * @return int|null
     */
    public function getSampleEverySecs(): ?int
    {
        return $this->sampleEverySecs ?? null;
    }
    /**
     * @param int|null $sampleEverySecs
     */
    public function setSampleEverySecs(?int $sampleEverySecs): self
    {
        $this->sampleEverySecs = $sampleEverySecs;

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
    /**
     * @return int|null
     */
    public function getWindowSecs(): ?int
    {
        return $this->windowSecs ?? null;
    }
    /**
     * @param int|null $windowSecs
     */
    public function setWindowSecs(?int $windowSecs): self
    {
        $this->windowSecs = $windowSecs;

        return $this;
    }
}