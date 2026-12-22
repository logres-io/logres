<?php

namespace Logres\Generated\Model;

class AuthenticateBeginResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var mixed|null
     */
    public $options;
    /**
     * @var string|null
     */
    public ?string $stateId;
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
     * @return mixed|null
     */
    public function getOptions()
    {
        return $this->options ?? null;
    }
    /**
     * @param mixed|null $options
     */
    public function setOptions($options): self
    {
        $this->options = $options;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStateId(): ?string
    {
        return $this->stateId ?? null;
    }
    /**
     * @param string|null $stateId
     */
    public function setStateId(?string $stateId): self
    {
        $this->stateId = $stateId;

        return $this;
    }
}