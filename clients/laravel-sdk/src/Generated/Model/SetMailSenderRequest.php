<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SetMailSenderRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * The client (id or identifier); absent: the platform sender, on a platform domain
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * [a-z][a-z0-9-]*; default is the default sender
     *
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $displayName;
    /**
     * @var string|null
     */
    public ?string $domainId;
    /**
     * @var string|null
     */
    public ?string $localPart;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'applicationCode' => 'applicationCode', 'clientId' => 'clientId', 'code' => 'code', 'displayName' => 'displayName', 'domainId' => 'domainId', 'localPart' => 'localPart'];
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
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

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
    public function getDisplayName(): ?string
    {
        return $this->displayName ?? null;
    }
    /**
     * @param string|null $displayName
     */
    public function setDisplayName(?string $displayName): self
    {
        $this->displayName = $displayName;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDomainId(): ?string
    {
        return $this->domainId ?? null;
    }
    /**
     * @param string|null $domainId
     */
    public function setDomainId(?string $domainId): self
    {
        $this->domainId = $domainId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLocalPart(): ?string
    {
        return $this->localPart ?? null;
    }
    /**
     * @param string|null $localPart
     */
    public function setLocalPart(?string $localPart): self
    {
        $this->localPart = $localPart;

        return $this;
    }
}