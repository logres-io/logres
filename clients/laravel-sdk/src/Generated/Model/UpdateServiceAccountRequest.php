<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateServiceAccountRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Client links; replaces the set when present (an empty array clears it). Their count decides the token tier.
     *
     * @var list<string>|null
     */
    public ?array $clientIds;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * Descriptive tier: ANCHOR (no clientIds), CLIENT (one) or PARTNER (several). Tokens follow the client links, so a scope that disagrees with them is refused 400 SCOPE_REACH_MISMATCH; change both together, or omit it.
     *
     * @var string|null
     */
    public ?string $scope;
    /**
     * @var WebhookCredentialsDTO|null
     */
    public ?WebhookCredentialsDTO $webhookCredentials;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientIds' => 'clientIds', 'description' => 'description', 'name' => 'name', 'scope' => 'scope', 'webhookCredentials' => 'webhookCredentials'];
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
    public function getClientIds(): ?array
    {
        return $this->clientIds ?? null;
    }
    /**
     * @param list<string>|null $clientIds
     */
    public function setClientIds(?array $clientIds): self
    {
        $this->clientIds = $clientIds;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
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
     * @return string|null
     */
    public function getScope(): ?string
    {
        return $this->scope ?? null;
    }
    /**
     * @param string|null $scope
     */
    public function setScope(?string $scope): self
    {
        $this->scope = $scope;

        return $this;
    }
    /**
     * @return WebhookCredentialsDTO|null
     */
    public function getWebhookCredentials(): ?\Logres\Generated\Model\WebhookCredentialsDTO
    {
        return $this->webhookCredentials ?? null;
    }
    /**
     * @param WebhookCredentialsDTO|null $webhookCredentials
     */
    public function setWebhookCredentials(?\Logres\Generated\Model\WebhookCredentialsDTO $webhookCredentials): self
    {
        $this->webhookCredentials = $webhookCredentials;

        return $this;
    }
}