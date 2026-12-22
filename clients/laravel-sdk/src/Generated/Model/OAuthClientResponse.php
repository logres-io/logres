<?php

namespace Logres\Generated\Model;

class OAuthClientResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Algorithm that signs access tokens issued to this client; absent = the platform default.
     *
     * @var string|null
     */
    public ?string $accessTokenSignedResponseAlg;
    /**
     * @var bool|null
     */
    public ?bool $active;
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
     * @var list<OAuthClientApplicationRef>|null
     */
    public ?array $applications;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $clientName;
    /**
     * @var string|null
     */
    public ?string $clientType;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var list<string>|null
     */
    public ?array $defaultScopes;
    /**
     * @var list<string>|null
     */
    public ?array $grantTypes;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * Algorithm that signs ID tokens issued to this client (OIDC id_token_signed_response_alg).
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
     * @var \DateTime|null
     */
    public ?\DateTime $previousSecretExpiresAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $previousSecretLastUsedAt;
    /**
     * @var list<string>|null
     */
    public ?array $redirectUris;
    /**
     * @var string|null
     */
    public ?string $serviceAccountPrincipalId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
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
     * @return bool|null
     */
    public function getActive(): ?bool
    {
        return $this->active ?? null;
    }
    /**
     * @param bool|null $active
     */
    public function setActive(?bool $active): self
    {
        $this->active = $active;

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
     * @return list<OAuthClientApplicationRef>|null
     */
    public function getApplications(): ?array
    {
        return $this->applications ?? null;
    }
    /**
     * @param list<OAuthClientApplicationRef>|null $applications
     */
    public function setApplications(?array $applications): self
    {
        $this->applications = $applications;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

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
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt ?? null;
    }
    /**
     * @param \DateTime|null $createdAt
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;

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
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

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
     * @return \DateTime|null
     */
    public function getPreviousSecretExpiresAt(): ?\DateTime
    {
        return $this->previousSecretExpiresAt ?? null;
    }
    /**
     * @param \DateTime|null $previousSecretExpiresAt
     */
    public function setPreviousSecretExpiresAt(?\DateTime $previousSecretExpiresAt): self
    {
        $this->previousSecretExpiresAt = $previousSecretExpiresAt;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getPreviousSecretLastUsedAt(): ?\DateTime
    {
        return $this->previousSecretLastUsedAt ?? null;
    }
    /**
     * @param \DateTime|null $previousSecretLastUsedAt
     */
    public function setPreviousSecretLastUsedAt(?\DateTime $previousSecretLastUsedAt): self
    {
        $this->previousSecretLastUsedAt = $previousSecretLastUsedAt;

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
    /**
     * @return string|null
     */
    public function getServiceAccountPrincipalId(): ?string
    {
        return $this->serviceAccountPrincipalId ?? null;
    }
    /**
     * @param string|null $serviceAccountPrincipalId
     */
    public function setServiceAccountPrincipalId(?string $serviceAccountPrincipalId): self
    {
        $this->serviceAccountPrincipalId = $serviceAccountPrincipalId;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt ?? null;
    }
    /**
     * @param \DateTime|null $updatedAt
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}