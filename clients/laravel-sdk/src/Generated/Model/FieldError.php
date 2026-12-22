<?php

namespace Logres\Generated\Model;

class FieldError
{
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $field;
    /**
     * @var string|null
     */
    public ?string $message;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getField(): ?string
    {
        return $this->field ?? null;
    }
    /**
     * @param string|null $field
     */
    public function setField(?string $field): self
    {
        $this->field = $field;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message ?? null;
    }
    /**
     * @param string|null $message
     */
    public function setMessage(?string $message): self
    {
        $this->message = $message;

        return $this;
    }
}