<?php

namespace Logres\Generated\Model;

class SyncMailTypeRequest
{
    /**
     * {application}:{subdomain}:{aggregate}:{message}; the first segment is the application of the path
     *
     * @var string|null
     */
    public ?string $code;
    /**
     * At most 1000 characters
     *
     * @var string|null
     */
    public ?string $description;
    /**
     * 1 to 100 characters, shown on the operator's pages
     *
     * @var string|null
     */
    public ?string $name;
    /**
     * The declared repeat window, 0 (off) to 86400; an operator's value overrides it and is kept
     *
     * @var int|null
     */
    public ?int $repeatWindowSeconds;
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
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRepeatWindowSeconds(): ?int
    {
        return $this->repeatWindowSeconds ?? null;
    }
    /**
     * @param int|null $repeatWindowSeconds
     */
    public function setRepeatWindowSeconds(?int $repeatWindowSeconds): self
    {
        $this->repeatWindowSeconds = $repeatWindowSeconds;

        return $this;
    }
}