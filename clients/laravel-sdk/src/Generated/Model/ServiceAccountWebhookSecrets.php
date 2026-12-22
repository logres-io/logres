<?php

namespace Logres\Generated\Model;

class ServiceAccountWebhookSecrets
{
    /**
     * @var string|null
     */
    public ?string $authToken;
    /**
     * @var string|null
     */
    public ?string $signingSecret;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAuthToken(): ?string
    {
        return $this->authToken ?? null;
    }
    /**
     * @param string|null $authToken
     */
    public function setAuthToken(?string $authToken): self
    {
        $this->authToken = $authToken;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSigningSecret(): ?string
    {
        return $this->signingSecret ?? null;
    }
    /**
     * @param string|null $signingSecret
     */
    public function setSigningSecret(?string $signingSecret): self
    {
        $this->signingSecret = $signingSecret;

        return $this;
    }
}