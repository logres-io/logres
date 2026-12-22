<?php

namespace Logres\Generated\Model;

class IngestionConfigDeletedResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The codes of every ingestion that names the entry; each is now MISSING and does not run until the entry is set again
     *
     * @var list<string>|null
     */
    public ?array $ingestions;
    /**
     * @var string|null
     */
    public ?string $key;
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
     * @return list<string>|null
     */
    public function getIngestions(): ?array
    {
        return $this->ingestions ?? null;
    }
    /**
     * @param list<string>|null $ingestions
     */
    public function setIngestions(?array $ingestions): self
    {
        $this->ingestions = $ingestions;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getKey(): ?string
    {
        return $this->key ?? null;
    }
    /**
     * @param string|null $key
     */
    public function setKey(?string $key): self
    {
        $this->key = $key;

        return $this;
    }
}