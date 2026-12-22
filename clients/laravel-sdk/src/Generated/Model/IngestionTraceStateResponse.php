<?php

namespace Logres\Generated\Model;

class IngestionTraceStateResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $enabledAt;
    /**
     * @var string|null
     */
    public ?string $enabledBy;
    /**
     * No runtime captures past this; switching off sets it to the switch-off time
     *
     * @var \DateTime|null
     */
    public ?\DateTime $hardStop;
    /**
     * The window is open now (hardStop is in the future)
     *
     * @var bool|null
     */
    public ?bool $live;
    /**
     * The longest window that may be switched on
     *
     * @var int|null
     */
    public ?int $maxWindowSecs;
    /**
     * A runtime starts a capture of this ingestion at most this often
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
     * How long each runtime captures, counted from when it first sees the window
     *
     * @var int|null
     */
    public ?int $windowSecs;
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
     * @return \DateTime|null
     */
    public function getEnabledAt(): ?\DateTime
    {
        return $this->enabledAt ?? null;
    }
    /**
     * @param \DateTime|null $enabledAt
     */
    public function setEnabledAt(?\DateTime $enabledAt): self
    {
        $this->enabledAt = $enabledAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEnabledBy(): ?string
    {
        return $this->enabledBy ?? null;
    }
    /**
     * @param string|null $enabledBy
     */
    public function setEnabledBy(?string $enabledBy): self
    {
        $this->enabledBy = $enabledBy;

        return $this;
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
     * @return bool|null
     */
    public function getLive(): ?bool
    {
        return $this->live ?? null;
    }
    /**
     * @param bool|null $live
     */
    public function setLive(?bool $live): self
    {
        $this->live = $live;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getMaxWindowSecs(): ?int
    {
        return $this->maxWindowSecs ?? null;
    }
    /**
     * @param int|null $maxWindowSecs
     */
    public function setMaxWindowSecs(?int $maxWindowSecs): self
    {
        $this->maxWindowSecs = $maxWindowSecs;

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