<?php

namespace Logres\Generated\Model;

class FieldTokenActor
{
    /**
     * @var string|null
     */
    public ?string $sub;
    /**
     * @var string|null
     */
    public ?string $typ;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getSub(): ?string
    {
        return $this->sub ?? null;
    }
    /**
     * @param string|null $sub
     */
    public function setSub(?string $sub): self
    {
        $this->sub = $sub;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTyp(): ?string
    {
        return $this->typ ?? null;
    }
    /**
     * @param string|null $typ
     */
    public function setTyp(?string $typ): self
    {
        $this->typ = $typ;

        return $this;
    }
}