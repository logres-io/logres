<?php

namespace Logres\Generated\Model;

class LoginAttemptResponse
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * @var string|null
     */
    protected $attemptType;
    /**
     * @var \DateTime|null
     */
    protected $attemptedAt;
    /**
     * @var string|null
     */
    protected $failureReason;
    /**
     * @var string|null
     */
    protected $id;
    /**
     * @var string|null
     */
    protected $identifier;
    /**
     * @var array<string, string>|null
     */
    protected $idpClaims;
    /**
     * @var string|null
     */
    protected $ipAddress;
    /**
     * @var string|null
     */
    protected $oauthClientId;
    /**
     * @var string|null
     */
    protected $outcome;
    /**
     * @var string|null
     */
    protected $principalId;
    /**
     * @var string|null
     */
    protected $redirectUri;
    /**
     * @var string|null
     */
    protected $requestedIdentifier;
    /**
     * @var string|null
     */
    protected $userAgent;
    /**
     * @return string|null
     */
    public function getAttemptType(): ?string
    {
        return $this->attemptType;
    }
    /**
     * @param string|null $attemptType
     *
     * @return self
     */
    public function setAttemptType(?string $attemptType): self
    {
        $this->initialized['attemptType'] = true;
        $this->attemptType = $attemptType;
        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getAttemptedAt(): ?\DateTime
    {
        return $this->attemptedAt;
    }
    /**
     * @param \DateTime|null $attemptedAt
     *
     * @return self
     */
    public function setAttemptedAt(?\DateTime $attemptedAt): self
    {
        $this->initialized['attemptedAt'] = true;
        $this->attemptedAt = $attemptedAt;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getFailureReason(): ?string
    {
        return $this->failureReason;
    }
    /**
     * @param string|null $failureReason
     *
     * @return self
     */
    public function setFailureReason(?string $failureReason): self
    {
        $this->initialized['failureReason'] = true;
        $this->failureReason = $failureReason;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
     * @param string|null $id
     *
     * @return self
     */
    public function setId(?string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }
    /**
     * @param string|null $identifier
     *
     * @return self
     */
    public function setIdentifier(?string $identifier): self
    {
        $this->initialized['identifier'] = true;
        $this->identifier = $identifier;
        return $this;
    }
    /**
     * @return array<string, string>|null
     */
    public function getIdpClaims(): ?iterable
    {
        return $this->idpClaims;
    }
    /**
     * @param array<string, string>|null $idpClaims
     *
     * @return self
     */
    public function setIdpClaims(?iterable $idpClaims): self
    {
        $this->initialized['idpClaims'] = true;
        $this->idpClaims = $idpClaims;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }
    /**
     * @param string|null $ipAddress
     *
     * @return self
     */
    public function setIpAddress(?string $ipAddress): self
    {
        $this->initialized['ipAddress'] = true;
        $this->ipAddress = $ipAddress;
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
    public function getOutcome(): ?string
    {
        return $this->outcome;
    }
    /**
     * @param string|null $outcome
     *
     * @return self
     */
    public function setOutcome(?string $outcome): self
    {
        $this->initialized['outcome'] = true;
        $this->outcome = $outcome;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getPrincipalId(): ?string
    {
        return $this->principalId;
    }
    /**
     * @param string|null $principalId
     *
     * @return self
     */
    public function setPrincipalId(?string $principalId): self
    {
        $this->initialized['principalId'] = true;
        $this->principalId = $principalId;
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
    public function getRequestedIdentifier(): ?string
    {
        return $this->requestedIdentifier;
    }
    /**
     * @param string|null $requestedIdentifier
     *
     * @return self
     */
    public function setRequestedIdentifier(?string $requestedIdentifier): self
    {
        $this->initialized['requestedIdentifier'] = true;
        $this->requestedIdentifier = $requestedIdentifier;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }
    /**
     * @param string|null $userAgent
     *
     * @return self
     */
    public function setUserAgent(?string $userAgent): self
    {
        $this->initialized['userAgent'] = true;
        $this->userAgent = $userAgent;
        return $this;
    }
}