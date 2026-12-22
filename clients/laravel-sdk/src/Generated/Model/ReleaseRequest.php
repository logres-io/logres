<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class ReleaseRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The runtime is shutting down: it stops counting as live at once, for fair shares and for the instance guard.
     *
     * @var bool|null
     */
    public ?bool $goodbye;
    /**
     * Single-owner ingestions whose routes have stopped; their leases end now. One the runtime does not hold is ignored.
     *
     * @var list<string>|null
     */
    public ?array $ingestionIds;
    /**
     * The runtime process, as on poll. When it differs from the instance stored for runtimeId the release is refused with 409 RUNTIME_ID_IN_USE and changes nothing.
     *
     * @var string|null
     */
    public ?string $instanceId;
    /**
     * The releasing runtime, which must belong to the caller's account (else 403 RUNTIME_ID_NOT_OWNED)
     *
     * @var string|null
     */
    public ?string $runtimeId;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'goodbye' => 'goodbye', 'ingestionIds' => 'ingestionIds', 'instanceId' => 'instanceId', 'runtimeId' => 'runtimeId'];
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
    public function getGoodbye(): ?bool
    {
        return $this->goodbye ?? null;
    }
    /**
     * @param bool|null $goodbye
     */
    public function setGoodbye(?bool $goodbye): self
    {
        $this->goodbye = $goodbye;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getIngestionIds(): ?array
    {
        return $this->ingestionIds ?? null;
    }
    /**
     * @param list<string>|null $ingestionIds
     */
    public function setIngestionIds(?array $ingestionIds): self
    {
        $this->ingestionIds = $ingestionIds;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getInstanceId(): ?string
    {
        return $this->instanceId ?? null;
    }
    /**
     * @param string|null $instanceId
     */
    public function setInstanceId(?string $instanceId): self
    {
        $this->instanceId = $instanceId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntimeId(): ?string
    {
        return $this->runtimeId ?? null;
    }
    /**
     * @param string|null $runtimeId
     */
    public function setRuntimeId(?string $runtimeId): self
    {
        $this->runtimeId = $runtimeId;

        return $this;
    }
}