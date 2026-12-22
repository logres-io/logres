<?php

namespace Logres\Generated\Model;

class ApplicationLoginClientCredentials
{
    /**
     * @var string|null
     */
    public ?string $clientType;
    /**
     * @var ApplicationOAuthClientCredentials|null
     */
    public ?ApplicationOAuthClientCredentials $oauthClient;
    /**
     * @var list<string>|null
     */
    public ?array $redirectUris;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getClientType(): ?string
    {
        return $this->clientType ?? null;
    }
    /**
     * @param string|null $clientType
     */
    public function setClientType(?string $clientType): self
    {
        $this->clientType = $clientType;

        return $this;
    }
    /**
     * @return ApplicationOAuthClientCredentials|null
     */
    public function getOauthClient(): ?\Logres\Generated\Model\ApplicationOAuthClientCredentials
    {
        return $this->oauthClient ?? null;
    }
    /**
     * @param ApplicationOAuthClientCredentials|null $oauthClient
     */
    public function setOauthClient(?\Logres\Generated\Model\ApplicationOAuthClientCredentials $oauthClient): self
    {
        $this->oauthClient = $oauthClient;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getRedirectUris(): ?array
    {
        return $this->redirectUris ?? null;
    }
    /**
     * @param list<string>|null $redirectUris
     */
    public function setRedirectUris(?array $redirectUris): self
    {
        $this->redirectUris = $redirectUris;

        return $this;
    }
}