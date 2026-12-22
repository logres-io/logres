<?php

namespace Logres\Generated\Model;

class SyncMeterRequest
{
    /**
     * {application}:{subdomain}:{aggregate}:{meter}; the first segment is the application of the path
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
     * 1 to 100 characters, shown on the operator's pages and statements
     *
     * @var string|null
     */
    public ?string $name;
    /**
     * [a-z][a-z0-9-]{0,31}, such as count, bytes or seconds; never changes once synced
     *
     * @var string|null
     */
    public ?string $unit;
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
     * @return string|null
     */
    public function getUnit(): ?string
    {
        return $this->unit ?? null;
    }
    /**
     * @param string|null $unit
     */
    public function setUnit(?string $unit): self
    {
        $this->unit = $unit;

        return $this;
    }
}