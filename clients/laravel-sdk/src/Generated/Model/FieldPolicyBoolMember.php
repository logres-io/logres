<?php

namespace Logres\Generated\Model;

class FieldPolicyBoolMember
{
    /**
     * @var bool|null
     */
    public ?bool $effective;
    /**
     * The client does not let its applications override this member (set by platform administrators)
     *
     * @var bool|null
     */
    public ?bool $locked;
    /**
     * The application's own value; null when it follows the client
     *
     * @var bool|null
     */
    public ?bool $override;
    /**
     * The application has an override that does not apply: the client locked the member, or the application is not active and enabled for the client
     *
     * @var bool|null
     */
    public ?bool $overruled;
    /**
     * DEFAULT: the client has no policy of its own; CLIENT: the client's policy; APPLICATION: this application's override
     *
     * @var string|null
     */
    public ?string $source;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return bool|null
     */
    public function getEffective(): ?bool
    {
        return $this->effective ?? null;
    }
    /**
     * @param bool|null $effective
     */
    public function setEffective(?bool $effective): self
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
     * @return bool|null
     */
    public function getOverride(): ?bool
    {
        return $this->override ?? null;
    }
    /**
     * @param bool|null $override
     */
    public function setOverride(?bool $override): self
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