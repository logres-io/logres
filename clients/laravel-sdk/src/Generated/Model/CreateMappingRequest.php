<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateMappingRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    protected $dollarSchema;
    /**
     * @var list<string>|null
     */
    protected $additionalClientIds;
    /**
     * Permitted 2FA methods (TOTP, EMAIL_PIN). ≥1 required when require2fa is set.
     *
     * @var list<string>|null
     */
    protected $allowed2faMethods;
    /**
     * Create a user on first SSO sign-in when the person has no account. Default false: users must be created or invited first.
     *
     * @var bool|null
     */
    protected $autoCreateUsers;
    /**
     * DNS-like email domain (e.g. example.com)
     *
     * @var string|null
     */
    protected $emailDomain;
    /**
     * Send OIDC prompt=login so the identity provider asks for credentials even when it already has a session. Default false.
     *
     * @var bool|null
     */
    protected $forceIdpLogin;
    /**
     * @var list<string>|null
     */
    protected $grantedClientIds;
    /**
     * @var string|null
     */
    protected $identityProviderId;
    /**
     * Refuse an SSO login when the identity provider returns a user other than the requested email (typed, or an app's login_hint). Default true.
     *
     * @var bool|null
     */
    protected $matchRequestedEmail;
    /**
     * @var string|null
     */
    protected $primaryClientId;
    /**
     * @var int|null
     */
    protected $rememberDeviceDays;
    /**
     * @var bool|null
     */
    protected $rememberDeviceEnabled;
    /**
     * @var bool|null
     */
    protected $require2fa;
    /**
     * @var string|null
     */
    protected $requiredOidcTenantId;
    /**
     * Scope of mapping (ANCHOR, PARTNER, CLIENT)
     *
     * @var string|null
     */
    protected $scopeType;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @return string|null
     */
    public function getDollarSchema(): ?string
    {
        return $this->dollarSchema;
    }
    /**
     * A URL to the JSON Schema for this object.
     *
     * @param string|null $dollarSchema
     *
     * @return self
     */
    public function setDollarSchema(?string $dollarSchema): self
    {
        $this->initialized['dollarSchema'] = true;
        $this->dollarSchema = $dollarSchema;
        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getAdditionalClientIds(): ?array
    {
        return $this->additionalClientIds;
    }
    /**
     * @param list<string>|null $additionalClientIds
     *
     * @return self
     */
    public function setAdditionalClientIds(?array $additionalClientIds): self
    {
        $this->initialized['additionalClientIds'] = true;
        $this->additionalClientIds = $additionalClientIds;
        return $this;
    }
    /**
     * Permitted 2FA methods (TOTP, EMAIL_PIN). ≥1 required when require2fa is set.
     *
     * @return list<string>|null
     */
    public function getAllowed2faMethods(): ?array
    {
        return $this->allowed2faMethods;
    }
    /**
     * Permitted 2FA methods (TOTP, EMAIL_PIN). ≥1 required when require2fa is set.
     *
     * @param list<string>|null $allowed2faMethods
     *
     * @return self
     */
    public function setAllowed2faMethods(?array $allowed2faMethods): self
    {
        $this->initialized['allowed2faMethods'] = true;
        $this->allowed2faMethods = $allowed2faMethods;
        return $this;
    }
    /**
     * Create a user on first SSO sign-in when the person has no account. Default false: users must be created or invited first.
     *
     * @return bool|null
     */
    public function getAutoCreateUsers(): ?bool
    {
        return $this->autoCreateUsers;
    }
    /**
     * Create a user on first SSO sign-in when the person has no account. Default false: users must be created or invited first.
     *
     * @param bool|null $autoCreateUsers
     *
     * @return self
     */
    public function setAutoCreateUsers(?bool $autoCreateUsers): self
    {
        $this->initialized['autoCreateUsers'] = true;
        $this->autoCreateUsers = $autoCreateUsers;
        return $this;
    }
    /**
     * DNS-like email domain (e.g. example.com)
     *
     * @return string|null
     */
    public function getEmailDomain(): ?string
    {
        return $this->emailDomain;
    }
    /**
     * DNS-like email domain (e.g. example.com)
     *
     * @param string|null $emailDomain
     *
     * @return self
     */
    public function setEmailDomain(?string $emailDomain): self
    {
        $this->initialized['emailDomain'] = true;
        $this->emailDomain = $emailDomain;
        return $this;
    }
    /**
     * Send OIDC prompt=login so the identity provider asks for credentials even when it already has a session. Default false.
     *
     * @return bool|null
     */
    public function getForceIdpLogin(): ?bool
    {
        return $this->forceIdpLogin;
    }
    /**
     * Send OIDC prompt=login so the identity provider asks for credentials even when it already has a session. Default false.
     *
     * @param bool|null $forceIdpLogin
     *
     * @return self
     */
    public function setForceIdpLogin(?bool $forceIdpLogin): self
    {
        $this->initialized['forceIdpLogin'] = true;
        $this->forceIdpLogin = $forceIdpLogin;
        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getGrantedClientIds(): ?array
    {
        return $this->grantedClientIds;
    }
    /**
     * @param list<string>|null $grantedClientIds
     *
     * @return self
     */
    public function setGrantedClientIds(?array $grantedClientIds): self
    {
        $this->initialized['grantedClientIds'] = true;
        $this->grantedClientIds = $grantedClientIds;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getIdentityProviderId(): ?string
    {
        return $this->identityProviderId;
    }
    /**
     * @param string|null $identityProviderId
     *
     * @return self
     */
    public function setIdentityProviderId(?string $identityProviderId): self
    {
        $this->initialized['identityProviderId'] = true;
        $this->identityProviderId = $identityProviderId;
        return $this;
    }
    /**
     * Refuse an SSO login when the identity provider returns a user other than the requested email (typed, or an app's login_hint). Default true.
     *
     * @return bool|null
     */
    public function getMatchRequestedEmail(): ?bool
    {
        return $this->matchRequestedEmail;
    }
    /**
     * Refuse an SSO login when the identity provider returns a user other than the requested email (typed, or an app's login_hint). Default true.
     *
     * @param bool|null $matchRequestedEmail
     *
     * @return self
     */
    public function setMatchRequestedEmail(?bool $matchRequestedEmail): self
    {
        $this->initialized['matchRequestedEmail'] = true;
        $this->matchRequestedEmail = $matchRequestedEmail;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getPrimaryClientId(): ?string
    {
        return $this->primaryClientId;
    }
    /**
     * @param string|null $primaryClientId
     *
     * @return self
     */
    public function setPrimaryClientId(?string $primaryClientId): self
    {
        $this->initialized['primaryClientId'] = true;
        $this->primaryClientId = $primaryClientId;
        return $this;
    }
    /**
     * @return int|null
     */
    public function getRememberDeviceDays(): ?int
    {
        return $this->rememberDeviceDays;
    }
    /**
     * @param int|null $rememberDeviceDays
     *
     * @return self
     */
    public function setRememberDeviceDays(?int $rememberDeviceDays): self
    {
        $this->initialized['rememberDeviceDays'] = true;
        $this->rememberDeviceDays = $rememberDeviceDays;
        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRememberDeviceEnabled(): ?bool
    {
        return $this->rememberDeviceEnabled;
    }
    /**
     * @param bool|null $rememberDeviceEnabled
     *
     * @return self
     */
    public function setRememberDeviceEnabled(?bool $rememberDeviceEnabled): self
    {
        $this->initialized['rememberDeviceEnabled'] = true;
        $this->rememberDeviceEnabled = $rememberDeviceEnabled;
        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRequire2fa(): ?bool
    {
        return $this->require2fa;
    }
    /**
     * @param bool|null $require2fa
     *
     * @return self
     */
    public function setRequire2fa(?bool $require2fa): self
    {
        $this->initialized['require2fa'] = true;
        $this->require2fa = $require2fa;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getRequiredOidcTenantId(): ?string
    {
        return $this->requiredOidcTenantId;
    }
    /**
     * @param string|null $requiredOidcTenantId
     *
     * @return self
     */
    public function setRequiredOidcTenantId(?string $requiredOidcTenantId): self
    {
        $this->initialized['requiredOidcTenantId'] = true;
        $this->requiredOidcTenantId = $requiredOidcTenantId;
        return $this;
    }
    /**
     * Scope of mapping (ANCHOR, PARTNER, CLIENT)
     *
     * @return string|null
     */
    public function getScopeType(): ?string
    {
        return $this->scopeType;
    }
    /**
     * Scope of mapping (ANCHOR, PARTNER, CLIENT)
     *
     * @param string|null $scopeType
     *
     * @return self
     */
    public function setScopeType(?string $scopeType): self
    {
        $this->initialized['scopeType'] = true;
        $this->scopeType = $scopeType;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['dollarSchema' => ['$schema', 'getDollarSchema', 'setDollarSchema'], 'additionalClientIds' => ['additionalClientIds', 'getAdditionalClientIds', 'setAdditionalClientIds'], 'allowed2faMethods' => ['allowed2faMethods', 'getAllowed2faMethods', 'setAllowed2faMethods'], 'autoCreateUsers' => ['autoCreateUsers', 'getAutoCreateUsers', 'setAutoCreateUsers'], 'emailDomain' => ['emailDomain', 'getEmailDomain', 'setEmailDomain'], 'forceIdpLogin' => ['forceIdpLogin', 'getForceIdpLogin', 'setForceIdpLogin'], 'grantedClientIds' => ['grantedClientIds', 'getGrantedClientIds', 'setGrantedClientIds'], 'identityProviderId' => ['identityProviderId', 'getIdentityProviderId', 'setIdentityProviderId'], 'matchRequestedEmail' => ['matchRequestedEmail', 'getMatchRequestedEmail', 'setMatchRequestedEmail'], 'primaryClientId' => ['primaryClientId', 'getPrimaryClientId', 'setPrimaryClientId'], 'rememberDeviceDays' => ['rememberDeviceDays', 'getRememberDeviceDays', 'setRememberDeviceDays'], 'rememberDeviceEnabled' => ['rememberDeviceEnabled', 'getRememberDeviceEnabled', 'setRememberDeviceEnabled'], 'require2fa' => ['require2fa', 'getRequire2fa', 'setRequire2fa'], 'requiredOidcTenantId' => ['requiredOidcTenantId', 'getRequiredOidcTenantId', 'setRequiredOidcTenantId'], 'scopeType' => ['scopeType', 'getScopeType', 'setScopeType']];
    }
}