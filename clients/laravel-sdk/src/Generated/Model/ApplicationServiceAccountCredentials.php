<?php

namespace Logres\Generated\Model;

class ApplicationServiceAccountCredentials
{
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var ApplicationOAuthClientCredentials|null
     */
    public ?ApplicationOAuthClientCredentials $oauthClient;
    /**
     * @var string|null
     */
    public ?string $principalId;
    /**
     * @var ServiceAccountWebhookSecrets|null
     */
    public ?ServiceAccountWebhookSecrets $webhook;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
     * @return ApplicationOAuthClientCredentials|null
     */
    public function getOauthClient(): ?\Logres\Generated\Model\ApplicationOAuthClientCredentials
    {
        return $this->oauthClient ?? null;
    }
    /**
     * @param ApplicationOAuthClientCredentials|null $oauthClient
     */
    public function setOauthClient(?\Logres\Generated\Model\ApplicationOAuthClientCredentials $oauthClient): self
    {
        $this->oauthClient = $oauthClient;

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
     * @return ServiceAccountWebhookSecrets|null
     */
    public function getWebhook(): ?\Logres\Generated\Model\ServiceAccountWebhookSecrets
    {
        return $this->webhook ?? null;
    }
    /**
     * @param ServiceAccountWebhookSecrets|null $webhook
     */
    public function setWebhook(?\Logres\Generated\Model\ServiceAccountWebhookSecrets $webhook): self
    {
        $this->webhook = $webhook;

        return $this;
    }
}