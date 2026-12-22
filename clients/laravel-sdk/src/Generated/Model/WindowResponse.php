<?php

namespace Logres\Generated\Model;

class WindowResponse
{
    /**
     * true when the server supplied a bound the request did not (no since/until: the last 24 hours)
     *
     * @var bool|null
     */
    public ?bool $defaulted;
    /**
     * Start of the window (inclusive)
     *
     * @var \DateTime|null
     */
    public ?\DateTime $from;
    /**
     * End of the window; now when the request gave no until
     *
     * @var \DateTime|null
     */
    public ?\DateTime $to;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return bool|null
     */
    public function getDefaulted(): ?bool
    {
        return $this->defaulted ?? null;
    }
    /**
     * @param bool|null $defaulted
     */
    public function setDefaulted(?bool $defaulted): self
    {
        $this->defaulted = $defaulted;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getFrom(): ?\DateTime
    {
        return $this->from ?? null;
    }
    /**
     * @param \DateTime|null $from
     */
    public function setFrom(?\DateTime $from): self
    {
        $this->from = $from;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getTo(): ?\DateTime
    {
        return $this->to ?? null;
    }
    /**
     * @param \DateTime|null $to
     */
    public function setTo(?\DateTime $to): self
    {
        $this->to = $to;

        return $this;
    }
}