<?php

namespace Logres\Generated\Model;

class FieldPolicyIntMember
{
    /**
     * @var int|null
     */
    public ?int $effective;
    /**
     * @var bool|null
     */
    public ?bool $locked;
    /**
     * The application's own value; null when it follows the client
     *
     * @var int|null
     */
    public ?int $override;
    /**
     * @var bool|null
     */
    public ?bool $overruled;
    /**
     * @var string|null
     */
    public ?string $source;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getEffective(): ?int
    {
        return $this->effective ?? null;
    }
    /**
     * @param int|null $effective
     */
    public function setEffective(?int $effective): self
    {
        $this->effective = $effective;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getLocked(): ?bool
    {
        return $this->locked ?? null;
    }
    /**
     * @param bool|null $locked
     */
    public function setLocked(?bool $locked): self
    {
        $this->locked = $locked;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getOverride(): ?int
    {
        return $this->override ?? null;
    }
    /**
     * @param int|null $override
     */
    public function setOverride(?int $override): self
    {
        $this->override = $override;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getOverruled(): ?bool
    {
        return $this->overruled ?? null;
    }
    /**
     * @param bool|null $overruled
     */
    public function setOverruled(?bool $overruled): self
    {
        $this->overruled = $overruled;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source ?? null;
    }
    /**
     * @param string|null $source
     */
    public function setSource(?string $source): self
    {
        $this->source = $source;

        return $this;
    }
}