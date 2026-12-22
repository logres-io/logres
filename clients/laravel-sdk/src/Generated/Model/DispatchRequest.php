<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class DispatchRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var Dispatch|null
     */
    public ?Dispatch $dispatch;
    /**
     * @var string|null
     */
    public ?string $functionId;
    /**
     * @var string|null
     */
    public ?string $invocationId;
    /**
     * @var string|null
     */
    public ?string $payload;
    /**
     * @var string|null
     */
    public ?string $requestCorrelationId;
    /**
     * @var int|null
     */
    public ?int $version;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'dispatch' => 'dispatch', 'functionId' => 'functionId', 'invocationId' => 'invocationId', 'payload' => 'payload', 'requestCorrelationId' => 'requestCorrelationId', 'version' => 'version'];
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
     * @return Dispatch|null
     */
    public function getDispatch(): ?\Logres\Generated\Model\Dispatch
    {
        return $this->dispatch ?? null;
    }
    /**
     * @param Dispatch|null $dispatch
     */
    public function setDispatch(?\Logres\Generated\Model\Dispatch $dispatch): self
    {
        $this->dispatch = $dispatch;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getFunctionId(): ?string
    {
        return $this->functionId ?? null;
    }
    /**
     * @param string|null $functionId
     */
    public function setFunctionId(?string $functionId): self
    {
        $this->functionId = $functionId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getInvocationId(): ?string
    {
        return $this->invocationId ?? null;
    }
    /**
     * @param string|null $invocationId
     */
    public function setInvocationId(?string $invocationId): self
    {
        $this->invocationId = $invocationId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPayload(): ?string
    {
        return $this->payload ?? null;
    }
    /**
     * @param string|null $payload
     */
    public function setPayload(?string $payload): self
    {
        $this->payload = $payload;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRequestCorrelationId(): ?string
    {
        return $this->requestCorrelationId ?? null;
    }
    /**
     * @param string|null $requestCorrelationId
     */
    public function setRequestCorrelationId(?string $requestCorrelationId): self
    {
        $this->requestCorrelationId = $requestCorrelationId;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version ?? null;
    }
    /**
     * @param int|null $version
     */
    public function setVersion(?int $version): self
    {
        $this->version = $version;

        return $this;
    }
}