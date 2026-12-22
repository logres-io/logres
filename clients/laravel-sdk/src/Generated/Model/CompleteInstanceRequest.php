<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CompleteInstanceRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var mixed|null
     */
    public $completionResult;
    /**
     * @var string|null
     */
    public ?string $completionStatus;
    /**
     * SDK alias for completionResult
     *
     * @var mixed|null
     */
    public $result;
    /**
     * COMPLETED|FAILED|… (instance status) or SUCCESS|FAILURE (completion outcome)
     *
     * @var string|null
     */
    public ?string $status;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'completionResult' => 'completionResult', 'completionStatus' => 'completionStatus', 'result' => 'result', 'status' => 'status'];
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
     * @return mixed|null
     */
    public function getCompletionResult()
    {
        return $this->completionResult ?? null;
    }
    /**
     * @param mixed|null $completionResult
     */
    public function setCompletionResult($completionResult): self
    {
        $this->completionResult = $completionResult;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCompletionStatus(): ?string
    {
        return $this->completionStatus ?? null;
    }
    /**
     * @param string|null $completionStatus
     */
    public function setCompletionStatus(?string $completionStatus): self
    {
        $this->completionStatus = $completionStatus;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getResult()
    {
        return $this->result ?? null;
    }
    /**
     * @param mixed|null $result
     */
    public function setResult($result): self
    {
        $this->result = $result;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }
    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }
}