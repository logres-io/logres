<?php

namespace Logres\Generated\Model;

class CheckResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $meter;
    /**
     * @var string|null
     */
    public ?string $outcome;
    /**
     * @var int|null
     */
    public ?int $quantity;
    /**
     * EXCEEDED: the window's quota
     *
     * @var int|null
     */
    public ?int $quota;
    /**
     * ALLOWED: quota - used - quantity in the tightest window
     *
     * @var int|null
     */
    public ?int $remaining;
    /**
     * EXCEEDED: what the client used in the window
     *
     * @var int|null
     */
    public ?int $used;
    /**
     * The UTC window the answer is about
     *
     * @var string|null
     */
    public ?string $window;
    /**
     * When the window ends: an EXCEEDED caller can retry then
     *
     * @var \DateTime|null
     */
    public ?\DateTime $windowEndsAt;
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
     * @return string|null
     */
    public function getMeter(): ?string
    {
        return $this->meter ?? null;
    }
    /**
     * @param string|null $meter
     */
    public function setMeter(?string $meter): self
    {
        $this->meter = $meter;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOutcome(): ?string
    {
        return $this->outcome ?? null;
    }
    /**
     * @param string|null $outcome
     */
    public function setOutcome(?string $outcome): self
    {
        $this->outcome = $outcome;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getQuantity(): ?int
    {
        return $this->quantity ?? null;
    }
    /**
     * @param int|null $quantity
     */
    public function setQuantity(?int $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getQuota(): ?int
    {
        return $this->quota ?? null;
    }
    /**
     * @param int|null $quota
     */
    public function setQuota(?int $quota): self
    {
        $this->quota = $quota;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRemaining(): ?int
    {
        return $this->remaining ?? null;
    }
    /**
     * @param int|null $remaining
     */
    public function setRemaining(?int $remaining): self
    {
        $this->remaining = $remaining;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getUsed(): ?int
    {
        return $this->used ?? null;
    }
    /**
     * @param int|null $used
     */
    public function setUsed(?int $used): self
    {
        $this->used = $used;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getWindow(): ?string
    {
        return $this->window ?? null;
    }
    /**
     * @param string|null $window
     */
    public function setWindow(?string $window): self
    {
        $this->window = $window;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getWindowEndsAt(): ?\DateTime
    {
        return $this->windowEndsAt ?? null;
    }
    /**
     * @param \DateTime|null $windowEndsAt
     */
    public function setWindowEndsAt(?\DateTime $windowEndsAt): self
    {
        $this->windowEndsAt = $windowEndsAt;

        return $this;
    }
}