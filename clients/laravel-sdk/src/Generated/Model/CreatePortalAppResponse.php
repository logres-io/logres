<?php

namespace Logres\Generated\Model;

class CreatePortalAppResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $clientSecret;
    /**
     * @var string|null
     */
    public ?string $clientType;
    /**
     * @var string|null
     */
    public ?string $oauthClientId;
    /**
     * @var string|null
     */
    public ?string $oauthClientRowId;
    /**
     * @var PortalAppResponse|null
     */
    public ?PortalAppResponse $portalApp;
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
    public function getClientSecret(): ?string
    {
        return $this->clientSecret ?? null;
    }
    /**
     * @param string|null $clientSecret
     */
    public function setClientSecret(?string $clientSecret): self
    {
        $this->clientSecret = $clientSecret;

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
    public function getOauthClientRowId(): ?string
    {
        return $this->oauthClientRowId ?? null;
    }
    /**
     * @param string|null $oauthClientRowId
     */
    public function setOauthClientRowId(?string $oauthClientRowId): self
    {
        $this->oauthClientRowId = $oauthClientRowId;

        return $this;
    }
    /**
     * @return PortalAppResponse|null
     */
    public function getPortalApp(): ?\Logres\Generated\Model\PortalAppResponse
    {
        return $this->portalApp ?? null;
    }
    /**
     * @param PortalAppResponse|null $portalApp
     */
    public function setPortalApp(?\Logres\Generated\Model\PortalAppResponse $portalApp): self
    {
        $this->portalApp = $portalApp;

        return $this;
    }
}