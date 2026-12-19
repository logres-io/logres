<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class AuthenticateCompleteRequest implements AdditionalPropertiesInterface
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
     * @var mixed|null
     */
    protected $credential;
    /**
     * @var string|null
     */
    protected $oauthClientId;
    /**
     * @var string|null
     */
    protected $redirectUri;
    /**
     * @var string|null
     */
    protected $stateId;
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
     * @return mixed
     */
    public function getCredential()
    {
        return $this->credential;
    }
    /**
     * @param mixed $credential
     *
     * @return self
     */
    public function setCredential($credential): self
    {
        $this->initialized['credential'] = true;
        $this->credential = $credential;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getOauthClientId(): ?string
    {
        return $this->oauthClientId;
    }
    /**
     * @param string|null $oauthClientId
     *
     * @return self
     */
    public function setOauthClientId(?string $oauthClientId): self
    {
        $this->initialized['oauthClientId'] = true;
        $this->oauthClientId = $oauthClientId;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getRedirectUri(): ?string
    {
        return $this->redirectUri;
    }
    /**
     * @param string|null $redirectUri
     *
     * @return self
     */
    public function setRedirectUri(?string $redirectUri): self
    {
        $this->initialized['redirectUri'] = true;
        $this->redirectUri = $redirectUri;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getStateId(): ?string
    {
        return $this->stateId;
    }
    /**
     * @param string|null $stateId
     *
     * @return self
     */
    public function setStateId(?string $stateId): self
    {
        $this->initialized['stateId'] = true;
        $this->stateId = $stateId;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['dollarSchema' => ['$schema', 'getDollarSchema', 'setDollarSchema'], 'credential' => ['credential', 'getCredential', 'setCredential'], 'oauthClientId' => ['oauthClientId', 'getOauthClientId', 'setOauthClientId'], 'redirectUri' => ['redirectUri', 'getRedirectUri', 'setRedirectUri'], 'stateId' => ['stateId', 'getStateId', 'setStateId']];
    }
}