<?php

namespace Logres\Generated\Model;

class IdentityProviderResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Domains currently routed to this provider (derived from email-domain mappings)
     *
     * @var list<string>|null
     */
    public ?array $allowedEmailDomains;
    /**
     * @var list<string>|null
     */
    public ?array $allowedRoleIds;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var bool|null
     */
    public ?bool $hasClientSecret;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $oidcClientAuthMethod;
    /**
     * @var string|null
     */
    public ?string $oidcClientId;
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
     * @var bool|null
     */
    public ?bool $syncRolesFromIdp;
    /**
     * @var string|null
     */
    public ?string $type;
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
     * @return list<string>|null
     */
    public function getAllowedEmailDomains(): ?array
    {
        return $this->allowedEmailDomains ?? null;
    }
    /**
     * @param list<string>|null $allowedEmailDomains
     */
    public function setAllowedEmailDomains(?array $allowedEmailDomains): self
    {
        $this->allowedEmailDomains = $allowedEmailDomains;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getAllowedRoleIds(): ?array
    {
        return $this->allowedRoleIds ?? null;
    }
    /**
     * @param list<string>|null $allowedRoleIds
     */
    public function setAllowedRoleIds(?array $allowedRoleIds): self
    {
        $this->allowedRoleIds = $allowedRoleIds;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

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
     * @return bool|null
     */
    public function getHasClientSecret(): ?bool
    {
        return $this->hasClientSecret ?? null;
    }
    /**
     * @param bool|null $hasClientSecret
     */
    public function setHasClientSecret(?bool $hasClientSecret): self
    {
        $this->hasClientSecret = $hasClientSecret;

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
    /**
     * @return string|null
     */
    public function getOidcClientAuthMethod(): ?string
    {
        return $this->oidcClientAuthMethod ?? null;
    }
    /**
     * @param string|null $oidcClientAuthMethod
     */
    public function setOidcClientAuthMethod(?string $oidcClientAuthMethod): self
    {
        $this->oidcClientAuthMethod = $oidcClientAuthMethod;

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
     * @return bool|null
     */
    public function getSyncRolesFromIdp(): ?bool
    {
        return $this->syncRolesFromIdp ?? null;
    }
    /**
     * @param bool|null $syncRolesFromIdp
     */
    public function setSyncRolesFromIdp(?bool $syncRolesFromIdp): self
    {
        $this->syncRolesFromIdp = $syncRolesFromIdp;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type ?? null;
    }
    /**
     * @param string|null $type
     */
    public function setType(?string $type): self
    {
        $this->type = $type;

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