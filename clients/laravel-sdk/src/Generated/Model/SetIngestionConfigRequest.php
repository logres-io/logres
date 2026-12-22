<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SetIngestionConfigRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Secret values by the path of the setting they belong to (password, credential.secretAccessKey, auth.clientSecret). The platform names the secret: the name the value gives the setting, else the one the entry has now, else the entry's key and the path in kebab case (mix-positions-client-secret), writes the name into the value and the secret under it
     *
     * @var iterable<string, string>|null
     */
    public ?iterable $secretFields;
    /**
     * Secret values by secret name, written with the entry as SECRET values of the application's secrets section at the ingestion's client. Each name must be one the value names. Needs no bind-secrets permission for a name the write gives a value
     *
     * @var iterable<string, string>|null
     */
    public ?iterable $secrets;
    /**
     * The entry: the kind's settings as an inline source holds them, and optionally targetUrl. A secret setting holds the secret's name
     *
     * @var iterable<string, mixed>|null
     */
    public ?iterable $value;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'secretFields' => 'secretFields', 'secrets' => 'secrets', 'value' => 'value'];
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
     * @return iterable<string, string>|null
     */
    public function getSecretFields(): ?iterable
    {
        return $this->secretFields ?? null;
    }
    /**
     * @param iterable<string, string>|null $secretFields
     */
    public function setSecretFields(?iterable $secretFields): self
    {
        $this->secretFields = $secretFields;

        return $this;
    }
    /**
     * @return iterable<string, string>|null
     */
    public function getSecrets(): ?iterable
    {
        return $this->secrets ?? null;
    }
    /**
     * @param iterable<string, string>|null $secrets
     */
    public function setSecrets(?iterable $secrets): self
    {
        $this->secrets = $secrets;

        return $this;
    }
    /**
     * @return iterable<string, mixed>|null
     */
    public function getValue(): ?iterable
    {
        return $this->value ?? null;
    }
    /**
     * @param iterable<string, mixed>|null $value
     */
    public function setValue(?iterable $value): self
    {
        $this->value = $value;

        return $this;
    }
}