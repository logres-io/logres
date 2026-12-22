<?php

namespace Logres\Generated\Model;

class TraceContextResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * True for the built-in http context
     *
     * @var bool|null
     */
    public ?bool $builtIn;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $enabledUntil;
    /**
     * Live and switched on until switched off; enabledUntil is then its hard ceiling (indefiniteMaxDays after it was switched on), when it closes by itself
     *
     * @var bool|null
     */
    public ?bool $indefinite;
    /**
     * The ceiling, in days, of an until-switched-off window for this context; 0 when the context cannot take one (http)
     *
     * @var int|null
     */
    public ?int $indefiniteMaxDays;
    /**
     * The window is open now (enabledUntil is in the future)
     *
     * @var bool|null
     */
    public ?bool $live;
    /**
     * The longest timed window this context may be enabled for
     *
     * @var int|null
     */
    public ?int $maxMinutes;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * One invocation in N is captured; 1 = all
     *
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
    public function getBuiltIn(): ?bool
    {
        return $this->builtIn ?? null;
    }
    /**
     * @param bool|null $builtIn
     */
    public function setBuiltIn(?bool $builtIn): self
    {
        $this->builtIn = $builtIn;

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
     * @return \DateTime|null
     */
    public function getEnabledUntil(): ?\DateTime
    {
        return $this->enabledUntil ?? null;
    }
    /**
     * @param \DateTime|null $enabledUntil
     */
    public function setEnabledUntil(?\DateTime $enabledUntil): self
    {
        $this->enabledUntil = $enabledUntil;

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
    public function getIndefiniteMaxDays(): ?int
    {
        return $this->indefiniteMaxDays ?? null;
    }
    /**
     * @param int|null $indefiniteMaxDays
     */
    public function setIndefiniteMaxDays(?int $indefiniteMaxDays): self
    {
        $this->indefiniteMaxDays = $indefiniteMaxDays;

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
    public function getMaxMinutes(): ?int
    {
        return $this->maxMinutes ?? null;
    }
    /**
     * @param int|null $maxMinutes
     */
    public function setMaxMinutes(?int $maxMinutes): self
    {
        $this->maxMinutes = $maxMinutes;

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