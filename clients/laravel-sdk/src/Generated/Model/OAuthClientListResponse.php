<?php

namespace Logres\Generated\Model;

class OAuthClientListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<OAuthClientResponse>|null
     */
    public ?array $clients;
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
     * @return list<OAuthClientResponse>|null
     */
    public function getClients(): ?array
    {
        return $this->clients ?? null;
    }
    /**
     * @param list<OAuthClientResponse>|null $clients
     */
    public function setClients(?array $clients): self
    {
        $this->clients = $clients;

        return $this;
    }
}