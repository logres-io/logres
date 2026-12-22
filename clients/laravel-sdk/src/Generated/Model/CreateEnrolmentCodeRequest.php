<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateEnrolmentCodeRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<string>|null
     */
    public ?array $appCodes;
    /**
     * PERSONAL devices only
     *
     * @var string|null
     */
    public ?string $assignedWorkerId;
    /**
     * A clt_ id or the client's identifier
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $label;
    /**
     * @var string|null
     */
    public ?string $mode;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'appCodes' => 'appCodes', 'assignedWorkerId' => 'assignedWorkerId', 'clientId' => 'clientId', 'label' => 'label', 'mode' => 'mode'];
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
    public function getAppCodes(): ?array
    {
        return $this->appCodes ?? null;
    }
    /**
     * @param list<string>|null $appCodes
     */
    public function setAppCodes(?array $appCodes): self
    {
        $this->appCodes = $appCodes;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAssignedWorkerId(): ?string
    {
        return $this->assignedWorkerId ?? null;
    }
    /**
     * @param string|null $assignedWorkerId
     */
    public function setAssignedWorkerId(?string $assignedWorkerId): self
    {
        $this->assignedWorkerId = $assignedWorkerId;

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
    public function getLabel(): ?string
    {
        return $this->label ?? null;
    }
    /**
     * @param string|null $label
     */
    public function setLabel(?string $label): self
    {
        $this->label = $label;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMode(): ?string
    {
        return $this->mode ?? null;
    }
    /**
     * @param string|null $mode
     */
    public function setMode(?string $mode): self
    {
        $this->mode = $mode;

        return $this;
    }
}