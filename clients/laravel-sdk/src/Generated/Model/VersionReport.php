<?php

namespace Logres\Generated\Model;

class VersionReport
{
    /**
     * @var string|null
     */
    public ?string $functionId;
    /**
     * @var int|null
     */
    public ?int $number;
    /**
     * @var string|null
     */
    public ?string $reason;
    /**
     * @var string|null
     */
    public ?string $state;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getFunctionId(): ?string
    {
        return $this->functionId ?? null;
    }
    /**
     * @param string|null $functionId
     */
    public function setFunctionId(?string $functionId): self
    {
        $this->functionId = $functionId;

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
    /**
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason ?? null;
    }
    /**
     * @param string|null $reason
     */
    public function setReason(?string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getState(): ?string
    {
        return $this->state ?? null;
    }
    /**
     * @param string|null $state
     */
    public function setState(?string $state): self
    {
        $this->state = $state;

        return $this;
    }
}