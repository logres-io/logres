<?php

namespace Logres\Generated\Model;

class CreateOAuthClientResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var OAuthClientResponse|null
     */
    public ?OAuthClientResponse $client;
    /**
     * @var string|null
     */
    public ?string $clientSecret;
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
     * @return OAuthClientResponse|null
     */
    public function getClient(): ?\Logres\Generated\Model\OAuthClientResponse
    {
        return $this->client ?? null;
    }
    /**
     * @param OAuthClientResponse|null $client
     */
    public function setClient(?\Logres\Generated\Model\OAuthClientResponse $client): self
    {
        $this->client = $client;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientSecret(): ?string
    {
        return $this->clientSecret ?? null;
    }
    /**
     * @param string|null $clientSecret
     */
    public function setClientSecret(?string $clientSecret): self
    {
        $this->clientSecret = $clientSecret;

        return $this;
    }
}