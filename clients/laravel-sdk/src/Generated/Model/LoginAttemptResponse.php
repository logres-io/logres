<?php

namespace Logres\Generated\Model;

class LoginAttemptResponse
{
    /**
     * @var string|null
     */
    public ?string $attemptType;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $attemptedAt;
    /**
     * @var string|null
     */
    public ?string $failureReason;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $identifier;
    /**
     * @var iterable<string, string>|null
     */
    public ?iterable $idpClaims;
    /**
     * @var string|null
     */
    public ?string $ipAddress;
    /**
     * @var string|null
     */
    public ?string $oauthClientId;
    /**
     * @var string|null
     */
    public ?string $outcome;
    /**
     * @var string|null
     */
    public ?string $principalId;
    /**
     * @var string|null
     */
    public ?string $redirectUri;
    /**
     * @var string|null
     */
    public ?string $requestedIdentifier;
    /**
     * @var string|null
     */
    public ?string $userAgent;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAttemptType(): ?string
    {
        return $this->attemptType ?? null;
    }
    /**
     * @param string|null $attemptType
     */
    public function setAttemptType(?string $attemptType): self
    {
        $this->attemptType = $attemptType;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getAttemptedAt(): ?\DateTime
    {
        return $this->attemptedAt ?? null;
    }
    /**
     * @param \DateTime|null $attemptedAt
     */
    public function setAttemptedAt(?\DateTime $attemptedAt): self
    {
        $this->attemptedAt = $attemptedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getFailureReason(): ?string
    {
        return $this->failureReason ?? null;
    }
    /**
     * @param string|null $failureReason
     */
    public function setFailureReason(?string $failureReason): self
    {
        $this->failureReason = $failureReason;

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
    public function getIdentifier(): ?string
    {
        return $this->identifier ?? null;
    }
    /**
     * @param string|null $identifier
     */
    public function setIdentifier(?string $identifier): self
    {
        $this->identifier = $identifier;

        return $this;
    }
    /**
     * @return iterable<string, string>|null
     */
    public function getIdpClaims(): ?iterable
    {
        return $this->idpClaims ?? null;
    }
    /**
     * @param iterable<string, string>|null $idpClaims
     */
    public function setIdpClaims(?iterable $idpClaims): self
    {
        $this->idpClaims = $idpClaims;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIpAddress(): ?string
    {
        return $this->ipAddress ?? null;
    }
    /**
     * @param string|null $ipAddress
     */
    public function setIpAddress(?string $ipAddress): self
    {
        $this->ipAddress = $ipAddress;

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
    public function getOutcome(): ?string
    {
        return $this->outcome ?? null;
    }
    /**
     * @param string|null $outcome
     */
    public function setOutcome(?string $outcome): self
    {
        $this->outcome = $outcome;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPrincipalId(): ?string
    {
        return $this->principalId ?? null;
    }
    /**
     * @param string|null $principalId
     */
    public function setPrincipalId(?string $principalId): self
    {
        $this->principalId = $principalId;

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
    public function getRequestedIdentifier(): ?string
    {
        return $this->requestedIdentifier ?? null;
    }
    /**
     * @param string|null $requestedIdentifier
     */
    public function setRequestedIdentifier(?string $requestedIdentifier): self
    {
        $this->requestedIdentifier = $requestedIdentifier;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUserAgent(): ?string
    {
        return $this->userAgent ?? null;
    }
    /**
     * @param string|null $userAgent
     */
    public function setUserAgent(?string $userAgent): self
    {
        $this->userAgent = $userAgent;

        return $this;
    }
}