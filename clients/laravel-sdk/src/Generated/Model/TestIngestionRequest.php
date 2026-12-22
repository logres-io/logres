<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class TestIngestionRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * With definition: code of the owning application, which must be of type INTEGRATION
     *
     * @var string|null
     */
    public ?string $application;
    /**
     * With definition: the client's id (clt_...) or identifier
     *
     * @var string|null
     */
    public ?string $client;
    /**
     * With definition: the ingestion's code, which is the config entry's key for a source that says config: true
     *
     * @var string|null
     */
    public ?string $code;
    /**
     * @var IngestionDefinition|null
     */
    public ?IngestionDefinition $definition;
    /**
     * Test this saved ingestion's live definition
     *
     * @var string|null
     */
    public ?string $ingestionId;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'application' => 'application', 'client' => 'client', 'code' => 'code', 'definition' => 'definition', 'ingestionId' => 'ingestionId'];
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
    public function getApplication(): ?string
    {
        return $this->application ?? null;
    }
    /**
     * @param string|null $application
     */
    public function setApplication(?string $application): self
    {
        $this->application = $application;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClient(): ?string
    {
        return $this->client ?? null;
    }
    /**
     * @param string|null $client
     */
    public function setClient(?string $client): self
    {
        $this->client = $client;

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
     * @return IngestionDefinition|null
     */
    public function getDefinition(): ?\Logres\Generated\Model\IngestionDefinition
    {
        return $this->definition ?? null;
    }
    /**
     * @param IngestionDefinition|null $definition
     */
    public function setDefinition(?\Logres\Generated\Model\IngestionDefinition $definition): self
    {
        $this->definition = $definition;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIngestionId(): ?string
    {
        return $this->ingestionId ?? null;
    }
    /**
     * @param string|null $ingestionId
     */
    public function setIngestionId(?string $ingestionId): self
    {
        $this->ingestionId = $ingestionId;

        return $this;
    }
}