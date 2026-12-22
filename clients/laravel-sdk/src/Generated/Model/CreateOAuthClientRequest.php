<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateOAuthClientRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Algorithm that signs access tokens issued to this client. Omitted = the platform default (FC_JWT_ACCESS_TOKEN_ALG, RS256 unless overridden); ML-DSA-65 is post-quantum (FIPS 204). Choose ML-DSA-65 only when every service that verifies this client's access tokens can verify ML-DSA-65.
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
     * PUBLIC or CONFIDENTIAL
     *
     * @var string|null
     */
    public ?string $clientType;
    /**
     * @var list<string>|null
     */
    public ?array $defaultScopes;
    /**
     * @var list<string>|null
     */
    public ?array $grantTypes;
    /**
     * Algorithm that signs ID tokens issued to this client (OIDC id_token_signed_response_alg). Default RS256; EdDSA is Ed25519 (RFC 8037); ML-DSA-65 is post-quantum (FIPS 204).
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
     * @var string|null
     */
    public ?string $principalId;
    /**
     * Replaces the template's path before the credential name; must lie under the platform's publishing prefix.
     *
     * @var string|null
     */
    public ?string $publishBasePath;
    /**
     * Also publish the client id and secret to the configured store (Parameter Store). Omitted takes the platform default (never for a PUBLIC client or one belonging to a service account); true is refused 400 CREDENTIAL_PUBLISHING_UNAVAILABLE when publishing is not configured, CREDENTIAL_PUBLISHING_NOT_CONFIDENTIAL for a PUBLIC client, CREDENTIAL_PUBLISHING_LINKED for a service account's client.
     *
     * @var bool|null
     */
    public ?bool $publishCredentials;
    /**
     * @var list<string>|null
     */
    public ?array $redirectUris;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'accessTokenSignedResponseAlg' => 'accessTokenSignedResponseAlg', 'allowedOrigins' => 'allowedOrigins', 'apiAccess' => 'apiAccess', 'applicationIds' => 'applicationIds', 'clientName' => 'clientName', 'clientType' => 'clientType', 'defaultScopes' => 'defaultScopes', 'grantTypes' => 'grantTypes', 'idTokenSignedResponseAlg' => 'idTokenSignedResponseAlg', 'pkceRequired' => 'pkceRequired', 'portalAppId' => 'portalAppId', 'portalClientId' => 'portalClientId', 'postLogoutRedirectUris' => 'postLogoutRedirectUris', 'principalId' => 'principalId', 'publishBasePath' => 'publishBasePath', 'publishCredentials' => 'publishCredentials', 'redirectUris' => 'redirectUris'];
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
     * @return string|null
     */
    public function getPrincipalId(): ?string
    {
        return $this->principalId ?? null;
    }
    /**
     * @param string|null $principalId
     */
    public function setPrincipalId(?string $principalId): self
    {
        $this->principalId = $principalId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPublishBasePath(): ?string
    {
        return $this->publishBasePath ?? null;
    }
    /**
     * @param string|null $publishBasePath
     */
    public function setPublishBasePath(?string $publishBasePath): self
    {
        $this->publishBasePath = $publishBasePath;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getPublishCredentials(): ?bool
    {
        return $this->publishCredentials ?? null;
    }
    /**
     * @param bool|null $publishCredentials
     */
    public function setPublishCredentials(?bool $publishCredentials): self
    {
        $this->publishCredentials = $publishCredentials;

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