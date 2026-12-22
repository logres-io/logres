<?php

namespace Logres\Generated\Model;

class ResetFieldWorkerPinResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var bool|null
     */
    public ?bool $pinChangeRequired;
    /**
     * @var string|null
     */
    public ?string $temporaryPin;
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
    public function getPinChangeRequired(): ?bool
    {
        return $this->pinChangeRequired ?? null;
    }
    /**
     * @param bool|null $pinChangeRequired
     */
    public function setPinChangeRequired(?bool $pinChangeRequired): self
    {
        $this->pinChangeRequired = $pinChangeRequired;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTemporaryPin(): ?string
    {
        return $this->temporaryPin ?? null;
    }
    /**
     * @param string|null $temporaryPin
     */
    public function setTemporaryPin(?string $temporaryPin): self
    {
        $this->temporaryPin = $temporaryPin;

        return $this;
    }
}