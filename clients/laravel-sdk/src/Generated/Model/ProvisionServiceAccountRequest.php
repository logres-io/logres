<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class ProvisionServiceAccountRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Replaces the template's path before the credential name; must lie under the platform's publishing prefix.
     *
     * @var string|null
     */
    public ?string $publishBasePath;
    /**
     * Also publish the provisioned credentials to the configured store (Parameter Store). Omitted takes the platform default; true is refused 400 CREDENTIAL_PUBLISHING_UNAVAILABLE when publishing is not configured.
     *
     * @var bool|null
     */
    public ?bool $publishCredentials;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'publishBasePath' => 'publishBasePath', 'publishCredentials' => 'publishCredentials'];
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
}