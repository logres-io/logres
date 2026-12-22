<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateOAuthClientRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Algorithm that signs access tokens issued to this client: RS256 or ML-DSA-65. Empty string resets to the platform default; omitted keeps the current value. Choose ML-DSA-65 only when every service that verifies this client's access tokens can verify ML-DSA-65.
     *
     * @var string|null
     */
    public ?string $accessTokenSignedResponseAlg;
    /**
     * @var list<string>|null
     */
    public ?array $allowedOrigins;
    /**
     * @var bool|null
     */
    public ?bool $apiAccess;
    /**
     * @var list<string>|null
     */
    public ?array $applicationIds;
    /**
     * @var string|null
     */
    public ?string $clientName;
    /**
     * @var list<string>|null
     */
    public ?array $defaultScopes;
    /**
     * @var list<string>|null
     */
    public ?array $grantTypes;
    /**
     * Algorithm that signs ID tokens issued to this client: RS256, EdDSA or ML-DSA-65. Empty string resets to the default (RS256); omitted keeps the current value.
     *
     * @var string|null
     */
    public ?string $idTokenSignedResponseAlg;
    /**
     * @var bool|null
     */
    public ?bool $pkceRequired;
    /**
     * @var string|null
     */
    public ?string $portalAppId;
    /**
     * @var string|null
     */
    public ?string $portalClientId;
    /**
     * @var list<string>|null
     */
    public ?array $postLogoutRedirectUris;
    /**
     * @var list<string>|null
     */
    public ?array $redirectUris;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'accessTokenSignedResponseAlg' => 'accessTokenSignedResponseAlg', 'allowedOrigins' => 'allowedOrigins', 'apiAccess' => 'apiAccess', 'applicationIds' => 'applicationIds', 'clientName' => 'clientName', 'defaultScopes' => 'defaultScopes', 'grantTypes' => 'grantTypes', 'idTokenSignedResponseAlg' => 'idTokenSignedResponseAlg', 'pkceRequired' => 'pkceRequired', 'portalAppId' => 'portalAppId', 'portalClientId' => 'portalClientId', 'postLogoutRedirectUris' => 'postLogoutRedirectUris', 'redirectUris' => 'redirectUris'];
    }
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
     * @return string|null
     */
    public function getAccessTokenSignedResponseAlg(): ?string
    {
        return $this->accessTokenSignedResponseAlg ?? null;
    }
    /**
     * @param string|null $accessTokenSignedResponseAlg
     */
    public function setAccessTokenSignedResponseAlg(?string $accessTokenSignedResponseAlg): self
    {
        $this->accessTokenSignedResponseAlg = $accessTokenSignedResponseAlg;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getAllowedOrigins(): ?array
    {
        return $this->allowedOrigins ?? null;
    }
    /**
     * @param list<string>|null $allowedOrigins
     */
    public function setAllowedOrigins(?array $allowedOrigins): self
    {
        $this->allowedOrigins = $allowedOrigins;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getApiAccess(): ?bool
    {
        return $this->apiAccess ?? null;
    }
    /**
     * @param bool|null $apiAccess
     */
    public function setApiAccess(?bool $apiAccess): self
    {
        $this->apiAccess = $apiAccess;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getApplicationIds(): ?array
    {
        return $this->applicationIds ?? null;
    }
    /**
     * @param list<string>|null $applicationIds
     */
    public function setApplicationIds(?array $applicationIds): self
    {
        $this->applicationIds = $applicationIds;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientName(): ?string
    {
        return $this->clientName ?? null;
    }
    /**
     * @param string|null $clientName
     */
    public function setClientName(?string $clientName): self
    {
        $this->clientName = $clientName;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getDefaultScopes(): ?array
    {
        return $this->defaultScopes ?? null;
    }
    /**
     * @param list<string>|null $defaultScopes
     */
    public function setDefaultScopes(?array $defaultScopes): self
    {
        $this->defaultScopes = $defaultScopes;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getGrantTypes(): ?array
    {
        return $this->grantTypes ?? null;
    }
    /**
     * @param list<string>|null $grantTypes
     */
    public function setGrantTypes(?array $grantTypes): self
    {
        $this->grantTypes = $grantTypes;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIdTokenSignedResponseAlg(): ?string
    {
        return $this->idTokenSignedResponseAlg ?? null;
    }
    /**
     * @param string|null $idTokenSignedResponseAlg
     */
    public function setIdTokenSignedResponseAlg(?string $idTokenSignedResponseAlg): self
    {
        $this->idTokenSignedResponseAlg = $idTokenSignedResponseAlg;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getPkceRequired(): ?bool
    {
        return $this->pkceRequired ?? null;
    }
    /**
     * @param bool|null $pkceRequired
     */
    public function setPkceRequired(?bool $pkceRequired): self
    {
        $this->pkceRequired = $pkceRequired;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPortalAppId(): ?string
    {
        return $this->portalAppId ?? null;
    }
    /**
     * @param string|null $portalAppId
     */
    public function setPortalAppId(?string $portalAppId): self
    {
        $this->portalAppId = $portalAppId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPortalClientId(): ?string
    {
        return $this->portalClientId ?? null;
    }
    /**
     * @param string|null $portalClientId
     */
    public function setPortalClientId(?string $portalClientId): self
    {
        $this->portalClientId = $portalClientId;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getPostLogoutRedirectUris(): ?array
    {
        return $this->postLogoutRedirectUris ?? null;
    }
    /**
     * @param list<string>|null $postLogoutRedirectUris
     */
    public function setPostLogoutRedirectUris(?array $postLogoutRedirectUris): self
    {
        $this->postLogoutRedirectUris = $postLogoutRedirectUris;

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