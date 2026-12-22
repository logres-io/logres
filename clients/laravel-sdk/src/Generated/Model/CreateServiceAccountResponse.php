<?php

namespace Logres\Generated\Model;

class CreateServiceAccountResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var ServiceAccountOAuthSecrets|null
     */
    public ?ServiceAccountOAuthSecrets $oauth;
    /**
     * @var string|null
     */
    public ?string $principalId;
    /**
     * @var ServiceAccountResponse|null
     */
    public ?ServiceAccountResponse $serviceAccount;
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
     * @return ServiceAccountOAuthSecrets|null
     */
    public function getOauth(): ?\Logres\Generated\Model\ServiceAccountOAuthSecrets
    {
        return $this->oauth ?? null;
    }
    /**
     * @param ServiceAccountOAuthSecrets|null $oauth
     */
    public function setOauth(?\Logres\Generated\Model\ServiceAccountOAuthSecrets $oauth): self
    {
        $this->oauth = $oauth;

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
     * @return ServiceAccountResponse|null
     */
    public function getServiceAccount(): ?\Logres\Generated\Model\ServiceAccountResponse
    {
        return $this->serviceAccount ?? null;
    }
    /**
     * @param ServiceAccountResponse|null $serviceAccount
     */
    public function setServiceAccount(?\Logres\Generated\Model\ServiceAccountResponse $serviceAccount): self
    {
        $this->serviceAccount = $serviceAccount;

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