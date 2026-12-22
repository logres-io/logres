<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateIdentityProviderRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Desired set of domains routed to this provider; additions are mapped/claimed, removals fall back to internal auth
     *
     * @var list<string>|null
     */
    public ?array $allowedEmailDomains;
    /**
     * @var list<string>|null
     */
    public ?array $allowedRoleIds;
    /**
     * Scope for email-domain mappings this request creates: ANCHOR (platform administrators) or CLIENT (requires primaryClientId). Required when the request creates a new mapping. Existing mappings keep their scope; with CLIENT the client is linked on any mapping that has no primary client yet.
     *
     * @var string|null
     */
    public ?string $mappingScope;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * How the token request authenticates (OIDC only): CLIENT_SECRET (default), CERTIFICATE or FEDERATED. Certificates are generated in the console; a stored secret is kept when switching away.
     *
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
     * Client to link on mappings that are new or not yet linked to a primary client
     *
     * @var string|null
     */
    public ?string $primaryClientId;
    /**
     * @var bool|null
     */
    public ?bool $syncRolesFromIdp;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'allowedEmailDomains' => 'allowedEmailDomains', 'allowedRoleIds' => 'allowedRoleIds', 'mappingScope' => 'mappingScope', 'name' => 'name', 'oidcClientAuthMethod' => 'oidcClientAuthMethod', 'oidcClientId' => 'oidcClientId', 'oidcClientSecretRef' => 'oidcClientSecretRef', 'oidcIssuerPattern' => 'oidcIssuerPattern', 'oidcIssuerUrl' => 'oidcIssuerUrl', 'oidcMultiTenant' => 'oidcMultiTenant', 'primaryClientId' => 'primaryClientId', 'syncRolesFromIdp' => 'syncRolesFromIdp'];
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
    public function getMappingScope(): ?string
    {
        return $this->mappingScope ?? null;
    }
    /**
     * @param string|null $mappingScope
     */
    public function setMappingScope(?string $mappingScope): self
    {
        $this->mappingScope = $mappingScope;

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
}