<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class EnableFieldSharedWorkersRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Must be true: confirms acknowledgement that shared accounts remove individual accountability, must be recorded in the Decision Register, and are audited
     *
     * @var bool|null
     */
    public ?bool $acknowledged;
    /**
     * Required Decision Register reference documenting approval for this exception
     *
     * @var string|null
     */
    public ?string $decisionRef;
    /**
     * Optional notes or context for the audit trail
     *
     * @var string|null
     */
    public ?string $reason;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'acknowledged' => 'acknowledged', 'decisionRef' => 'decisionRef', 'reason' => 'reason'];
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
    public function getAcknowledged(): ?bool
    {
        return $this->acknowledged ?? null;
    }
    /**
     * @param bool|null $acknowledged
     */
    public function setAcknowledged(?bool $acknowledged): self
    {
        $this->acknowledged = $acknowledged;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDecisionRef(): ?string
    {
        return $this->decisionRef ?? null;
    }
    /**
     * @param string|null $decisionRef
     */
    public function setDecisionRef(?string $decisionRef): self
    {
        $this->decisionRef = $decisionRef;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason ?? null;
    }
    /**
     * @param string|null $reason
     */
    public function setReason(?string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }
}