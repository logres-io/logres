<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class AuthenticateCompleteRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var mixed|null
     */
    public $credential;
    /**
     * @var string|null
     */
    public ?string $oauthClientId;
    /**
     * @var string|null
     */
    public ?string $redirectUri;
    /**
     * @var string|null
     */
    public ?string $stateId;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'credential' => 'credential', 'oauthClientId' => 'oauthClientId', 'redirectUri' => 'redirectUri', 'stateId' => 'stateId'];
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
     * @return mixed|null
     */
    public function getCredential()
    {
        return $this->credential ?? null;
    }
    /**
     * @param mixed|null $credential
     */
    public function setCredential($credential): self
    {
        $this->credential = $credential;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOauthClientId(): ?string
    {
        return $this->oauthClientId ?? null;
    }
    /**
     * @param string|null $oauthClientId
     */
    public function setOauthClientId(?string $oauthClientId): self
    {
        $this->oauthClientId = $oauthClientId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRedirectUri(): ?string
    {
        return $this->redirectUri ?? null;
    }
    /**
     * @param string|null $redirectUri
     */
    public function setRedirectUri(?string $redirectUri): self
    {
        $this->redirectUri = $redirectUri;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStateId(): ?string
    {
        return $this->stateId ?? null;
    }
    /**
     * @param string|null $stateId
     */
    public function setStateId(?string $stateId): self
    {
        $this->stateId = $stateId;

        return $this;
    }
}