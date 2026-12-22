<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateServiceAccountRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var bool|null
     */
    public ?bool $allApplications;
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * @var list<string>|null
     */
    public ?array $clientIds;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * Replaces the template's path before the credential name; must lie under the platform's publishing prefix.
     *
     * @var string|null
     */
    public ?string $publishBasePath;
    /**
     * Also publish the minted credentials to the configured store (Parameter Store). Omitted takes the platform default; true is refused 400 CREDENTIAL_PUBLISHING_UNAVAILABLE when publishing is not configured.
     *
     * @var bool|null
     */
    public ?bool $publishCredentials;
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
        return ['dollarSchema' => '$schema', 'allApplications' => 'allApplications', 'applicationId' => 'applicationId', 'clientIds' => 'clientIds', 'code' => 'code', 'description' => 'description', 'name' => 'name', 'publishBasePath' => 'publishBasePath', 'publishCredentials' => 'publishCredentials', 'scope' => 'scope', 'webhookCredentials' => 'webhookCredentials'];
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
     * @return bool|null
     */
    public function getAllApplications(): ?bool
    {
        return $this->allApplications ?? null;
    }
    /**
     * @param bool|null $allApplications
     */
    public function setAllApplications(?bool $allApplications): self
    {
        $this->allApplications = $allApplications;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationId(): ?string
    {
        return $this->applicationId ?? null;
    }
    /**
     * @param string|null $applicationId
     */
    public function setApplicationId(?string $applicationId): self
    {
        $this->applicationId = $applicationId;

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
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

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
    public function getPublishBasePath(): ?string
    {
        return $this->publishBasePath ?? null;
    }
    /**
     * @param string|null $publishBasePath
     */
    public function setPublishBasePath(?string $publishBasePath): self
    {
        $this->publishBasePath = $publishBasePath;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getPublishCredentials(): ?bool
    {
        return $this->publishCredentials ?? null;
    }
    /**
     * @param bool|null $publishCredentials
     */
    public function setPublishCredentials(?bool $publishCredentials): self
    {
        $this->publishCredentials = $publishCredentials;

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