<?php

namespace Logres\Generated\Model;

class PrunedVersionResponse
{
    /**
     * @var string|null
     */
    public ?string $digest;
    /**
     * @var int|null
     */
    public ?int $number;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getDigest(): ?string
    {
        return $this->digest ?? null;
    }
    /**
     * @param string|null $digest
     */
    public function setDigest(?string $digest): self
    {
        $this->digest = $digest;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getNumber(): ?int
    {
        return $this->number ?? null;
    }
    /**
     * @param int|null $number
     */
    public function setNumber(?int $number): self
    {
        $this->number = $number;

        return $this;
    }
}