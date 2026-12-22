<?php

namespace Logres\Generated\Model;

class ErrorModel
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var iterable<string, mixed>|null
     */
    public ?iterable $details;
    /**
     * @var string|null
     */
    public ?string $error;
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
     * @return iterable<string, mixed>|null
     */
    public function getDetails(): ?iterable
    {
        return $this->details ?? null;
    }
    /**
     * @param iterable<string, mixed>|null $details
     */
    public function setDetails(?iterable $details): self
    {
        $this->details = $details;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getError(): ?string
    {
        return $this->error ?? null;
    }
    /**
     * @param string|null $error
     */
    public function setError(?string $error): self
    {
        $this->error = $error;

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