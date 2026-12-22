<?php

namespace Logres\Generated\Model;

class AuthConfigResponse
{
    /**
     * @var list<string>|null
     */
    public ?array $additionalClientIds;
    /**
     * @var string|null
     */
    public ?string $authProvider;
    /**
     * @var string|null
     */
    public ?string $configType;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $emailDomain;
    /**
     * @var list<string>|null
     */
    public ?array $grantedClientIds;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $oidcClientId;
    /**
     * @var string|null
     */
    public ?string $oidcClientSecretRef;
    /**
     * @var string|null
     */
    public ?string $oidcIssuerPattern;
    /**
     * @var string|null
     */
    public ?string $oidcIssuerUrl;
    /**
     * @var bool|null
     */
    public ?bool $oidcMultiTenant;
    /**
     * @var string|null
     */
    public ?string $primaryClientId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<string>|null
     */
    public function getAdditionalClientIds(): ?array
    {
        return $this->additionalClientIds ?? null;
    }
    /**
     * @param list<string>|null $additionalClientIds
     */
    public function setAdditionalClientIds(?array $additionalClientIds): self
    {
        $this->additionalClientIds = $additionalClientIds;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAuthProvider(): ?string
    {
        return $this->authProvider ?? null;
    }
    /**
     * @param string|null $authProvider
     */
    public function setAuthProvider(?string $authProvider): self
    {
        $this->authProvider = $authProvider;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getConfigType(): ?string
    {
        return $this->configType ?? null;
    }
    /**
     * @param string|null $configType
     */
    public function setConfigType(?string $configType): self
    {
        $this->configType = $configType;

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
     * @return string|null
     */
    public function getEmailDomain(): ?string
    {
        return $this->emailDomain ?? null;
    }
    /**
     * @param string|null $emailDomain
     */
    public function setEmailDomain(?string $emailDomain): self
    {
        $this->emailDomain = $emailDomain;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getGrantedClientIds(): ?array
    {
        return $this->grantedClientIds ?? null;
    }
    /**
     * @param list<string>|null $grantedClientIds
     */
    public function setGrantedClientIds(?array $grantedClientIds): self
    {
        $this->grantedClientIds = $grantedClientIds;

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
    public function getOidcClientId(): ?string
    {
        return $this->oidcClientId ?? null;
    }
    /**
     * @param string|null $oidcClientId
     */
    public function setOidcClientId(?string $oidcClientId): self
    {
        $this->oidcClientId = $oidcClientId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOidcClientSecretRef(): ?string
    {
        return $this->oidcClientSecretRef ?? null;
    }
    /**
     * @param string|null $oidcClientSecretRef
     */
    public function setOidcClientSecretRef(?string $oidcClientSecretRef): self
    {
        $this->oidcClientSecretRef = $oidcClientSecretRef;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOidcIssuerPattern(): ?string
    {
        return $this->oidcIssuerPattern ?? null;
    }
    /**
     * @param string|null $oidcIssuerPattern
     */
    public function setOidcIssuerPattern(?string $oidcIssuerPattern): self
    {
        $this->oidcIssuerPattern = $oidcIssuerPattern;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOidcIssuerUrl(): ?string
    {
        return $this->oidcIssuerUrl ?? null;
    }
    /**
     * @param string|null $oidcIssuerUrl
     */
    public function setOidcIssuerUrl(?string $oidcIssuerUrl): self
    {
        $this->oidcIssuerUrl = $oidcIssuerUrl;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getOidcMultiTenant(): ?bool
    {
        return $this->oidcMultiTenant ?? null;
    }
    /**
     * @param bool|null $oidcMultiTenant
     */
    public function setOidcMultiTenant(?bool $oidcMultiTenant): self
    {
        $this->oidcMultiTenant = $oidcMultiTenant;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPrimaryClientId(): ?string
    {
        return $this->primaryClientId ?? null;
    }
    /**
     * @param string|null $primaryClientId
     */
    public function setPrimaryClientId(?string $primaryClientId): self
    {
        $this->primaryClientId = $primaryClientId;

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