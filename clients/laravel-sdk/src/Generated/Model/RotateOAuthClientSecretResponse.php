<?php

namespace Logres\Generated\Model;

class RotateOAuthClientSecretResponse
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
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $clientSecret;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $previousSecretExpiresAt;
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
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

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
     * @return \DateTime|null
     */
    public function getPreviousSecretExpiresAt(): ?\DateTime
    {
        return $this->previousSecretExpiresAt ?? null;
    }
    /**
     * @param \DateTime|null $previousSecretExpiresAt
     */
    public function setPreviousSecretExpiresAt(?\DateTime $previousSecretExpiresAt): self
    {
        $this->previousSecretExpiresAt = $previousSecretExpiresAt;

        return $this;
    }
}