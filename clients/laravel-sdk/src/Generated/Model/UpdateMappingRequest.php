<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateMappingRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<string>|null
     */
    public ?array $additionalClientIds;
    /**
     * @var list<string>|null
     */
    public ?array $allowed2faMethods;
    /**
     * Create a user on first SSO sign-in when the person has no account. Absent leaves it unchanged.
     *
     * @var bool|null
     */
    public ?bool $autoCreateUsers;
    /**
     * Send OIDC prompt=login to the identity provider. Absent leaves it unchanged.
     *
     * @var bool|null
     */
    public ?bool $forceIdpLogin;
    /**
     * @var list<string>|null
     */
    public ?array $grantedClientIds;
    /**
     * Refuse an SSO login when the identity provider returns a user other than the requested email. Absent leaves it unchanged.
     *
     * @var bool|null
     */
    public ?bool $matchRequestedEmail;
    /**
     * @var string|null
     */
    public ?string $primaryClientId;
    /**
     * @var int|null
     */
    public ?int $rememberDeviceDays;
    /**
     * @var bool|null
     */
    public ?bool $rememberDeviceEnabled;
    /**
     * @var bool|null
     */
    public ?bool $require2fa;
    /**
     * @var string|null
     */
    public ?string $requiredOidcTenantId;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'additionalClientIds' => 'additionalClientIds', 'allowed2faMethods' => 'allowed2faMethods', 'autoCreateUsers' => 'autoCreateUsers', 'forceIdpLogin' => 'forceIdpLogin', 'grantedClientIds' => 'grantedClientIds', 'matchRequestedEmail' => 'matchRequestedEmail', 'primaryClientId' => 'primaryClientId', 'rememberDeviceDays' => 'rememberDeviceDays', 'rememberDeviceEnabled' => 'rememberDeviceEnabled', 'require2fa' => 'require2fa', 'requiredOidcTenantId' => 'requiredOidcTenantId'];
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
     * @return list<string>|null
     */
    public function getAllowed2faMethods(): ?array
    {
        return $this->allowed2faMethods ?? null;
    }
    /**
     * @param list<string>|null $allowed2faMethods
     */
    public function setAllowed2faMethods(?array $allowed2faMethods): self
    {
        $this->allowed2faMethods = $allowed2faMethods;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getAutoCreateUsers(): ?bool
    {
        return $this->autoCreateUsers ?? null;
    }
    /**
     * @param bool|null $autoCreateUsers
     */
    public function setAutoCreateUsers(?bool $autoCreateUsers): self
    {
        $this->autoCreateUsers = $autoCreateUsers;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getForceIdpLogin(): ?bool
    {
        return $this->forceIdpLogin ?? null;
    }
    /**
     * @param bool|null $forceIdpLogin
     */
    public function setForceIdpLogin(?bool $forceIdpLogin): self
    {
        $this->forceIdpLogin = $forceIdpLogin;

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
     * @return bool|null
     */
    public function getMatchRequestedEmail(): ?bool
    {
        return $this->matchRequestedEmail ?? null;
    }
    /**
     * @param bool|null $matchRequestedEmail
     */
    public function setMatchRequestedEmail(?bool $matchRequestedEmail): self
    {
        $this->matchRequestedEmail = $matchRequestedEmail;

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
     * @return int|null
     */
    public function getRememberDeviceDays(): ?int
    {
        return $this->rememberDeviceDays ?? null;
    }
    /**
     * @param int|null $rememberDeviceDays
     */
    public function setRememberDeviceDays(?int $rememberDeviceDays): self
    {
        $this->rememberDeviceDays = $rememberDeviceDays;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRememberDeviceEnabled(): ?bool
    {
        return $this->rememberDeviceEnabled ?? null;
    }
    /**
     * @param bool|null $rememberDeviceEnabled
     */
    public function setRememberDeviceEnabled(?bool $rememberDeviceEnabled): self
    {
        $this->rememberDeviceEnabled = $rememberDeviceEnabled;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRequire2fa(): ?bool
    {
        return $this->require2fa ?? null;
    }
    /**
     * @param bool|null $require2fa
     */
    public function setRequire2fa(?bool $require2fa): self
    {
        $this->require2fa = $require2fa;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRequiredOidcTenantId(): ?string
    {
        return $this->requiredOidcTenantId ?? null;
    }
    /**
     * @param string|null $requiredOidcTenantId
     */
    public function setRequiredOidcTenantId(?string $requiredOidcTenantId): self
    {
        $this->requiredOidcTenantId = $requiredOidcTenantId;

        return $this;
    }
}