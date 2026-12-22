<?php

namespace Logres\Generated\Model;

class SetChange
{
    /**
     * @var string|null
     */
    public ?string $action;
    /**
     * @var string|null
     */
    public ?string $application;
    /**
     * @var list<string>|null
     */
    public ?array $changed;
    /**
     * @var string|null
     */
    public ?string $client;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $ingestionId;
    /**
     * @var list<string>|null
     */
    public ?array $warnings;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAction(): ?string
    {
        return $this->action ?? null;
    }
    /**
     * @param string|null $action
     */
    public function setAction(?string $action): self
    {
        $this->action = $action;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplication(): ?string
    {
        return $this->application ?? null;
    }
    /**
     * @param string|null $application
     */
    public function setApplication(?string $application): self
    {
        $this->application = $application;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getChanged(): ?array
    {
        return $this->changed ?? null;
    }
    /**
     * @param list<string>|null $changed
     */
    public function setChanged(?array $changed): self
    {
        $this->changed = $changed;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClient(): ?string
    {
        return $this->client ?? null;
    }
    /**
     * @param string|null $client
     */
    public function setClient(?string $client): self
    {
        $this->client = $client;

        return $this;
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
    public function getIngestionId(): ?string
    {
        return $this->ingestionId ?? null;
    }
    /**
     * @param string|null $ingestionId
     */
    public function setIngestionId(?string $ingestionId): self
    {
        $this->ingestionId = $ingestionId;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getWarnings(): ?array
    {
        return $this->warnings ?? null;
    }
    /**
     * @param list<string>|null $warnings
     */
    public function setWarnings(?array $warnings): self
    {
        $this->warnings = $warnings;

        return $this;
    }
}