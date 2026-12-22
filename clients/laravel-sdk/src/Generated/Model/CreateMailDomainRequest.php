<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateMailDomainRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The client whose domain it is (id or identifier); absent: the platform's own
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $domain;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientId' => 'clientId', 'domain' => 'domain'];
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
    public function getDomain(): ?string
    {
        return $this->domain ?? null;
    }
    /**
     * @param string|null $domain
     */
    public function setDomain(?string $domain): self
    {
        $this->domain = $domain;

        return $this;
    }
}