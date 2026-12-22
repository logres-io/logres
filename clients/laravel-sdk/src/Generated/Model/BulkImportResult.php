<?php

namespace Logres\Generated\Model;

class BulkImportResult
{
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * @var int|null
     */
    public ?int $row;
    /**
     * created | exists | dropped | error
     *
     * @var string|null
     */
    public ?string $status;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email ?? null;
    }
    /**
     * @param string|null $email
     */
    public function setEmail(?string $email): self
    {
        $this->email = $email;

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
    /**
     * @return int|null
     */
    public function getRow(): ?int
    {
        return $this->row ?? null;
    }
    /**
     * @param int|null $row
     */
    public function setRow(?int $row): self
    {
        $this->row = $row;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }
    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }
}