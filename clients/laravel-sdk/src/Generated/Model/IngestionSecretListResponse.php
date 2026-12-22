<?php

namespace Logres\Generated\Model;

class IngestionSecretListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The source's settings are in a config entry and the secret names it binds are withheld: they are shown only to a caller who can update ingestions (ingestion:update)
     *
     * @var bool|null
     */
    public ?bool $namesHidden;
    /**
     * @var list<IngestionSecretResponse>|null
     */
    public ?array $secrets;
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
    public function getNamesHidden(): ?bool
    {
        return $this->namesHidden ?? null;
    }
    /**
     * @param bool|null $namesHidden
     */
    public function setNamesHidden(?bool $namesHidden): self
    {
        $this->namesHidden = $namesHidden;

        return $this;
    }
    /**
     * @return list<IngestionSecretResponse>|null
     */
    public function getSecrets(): ?array
    {
        return $this->secrets ?? null;
    }
    /**
     * @param list<IngestionSecretResponse>|null $secrets
     */
    public function setSecrets(?array $secrets): self
    {
        $this->secrets = $secrets;

        return $this;
    }
}