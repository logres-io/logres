<?php

namespace Logres\Generated\Model;

class IngestionSecretResponse
{
    /**
     * The live definition names it, so its runtime may fetch it; false for a name only fetched under an earlier live version
     *
     * @var bool|null
     */
    public ?bool $bound;
    /**
     * Per runtime, newest first; empty when no runtime has fetched it
     *
     * @var list<IngestionSecretFetchResponse>|null
     */
    public ?array $fetches;
    /**
     * @var string|null
     */
    public ?string $name;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return bool|null
     */
    public function getBound(): ?bool
    {
        return $this->bound ?? null;
    }
    /**
     * @param bool|null $bound
     */
    public function setBound(?bool $bound): self
    {
        $this->bound = $bound;

        return $this;
    }
    /**
     * @return list<IngestionSecretFetchResponse>|null
     */
    public function getFetches(): ?array
    {
        return $this->fetches ?? null;
    }
    /**
     * @param list<IngestionSecretFetchResponse>|null $fetches
     */
    public function setFetches(?array $fetches): self
    {
        $this->fetches = $fetches;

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
}