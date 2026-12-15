<?php

namespace FlowCatalyst\Generated\Model;

use FlowCatalyst\Generated\Runtime\AdditionalAndPatternProperties;
use FlowCatalyst\Generated\Runtime\AdditionalPropertiesInterface;
class EnableFieldSharedWorkersRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    protected $dollarSchema;
    /**
     * Must be true: confirms acknowledgement that shared accounts remove individual accountability, must be recorded in the Decision Register, and are audited
     *
     * @var bool|null
     */
    protected $acknowledged;
    /**
     * Required Decision Register reference documenting approval for this exception
     *
     * @var string|null
     */
    protected $decisionRef;
    /**
     * Optional notes or context for the audit trail
     *
     * @var string|null
     */
    protected $reason;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @return string|null
     */
    public function getDollarSchema(): ?string
    {
        return $this->dollarSchema;
    }
    /**
     * A URL to the JSON Schema for this object.
     *
     * @param string|null $dollarSchema
     *
     * @return self
     */
    public function setDollarSchema(?string $dollarSchema): self
    {
        $this->initialized['dollarSchema'] = true;
        $this->dollarSchema = $dollarSchema;
        return $this;
    }
    /**
     * Must be true: confirms acknowledgement that shared accounts remove individual accountability, must be recorded in the Decision Register, and are audited
     *
     * @return bool|null
     */
    public function getAcknowledged(): ?bool
    {
        return $this->acknowledged;
    }
    /**
     * Must be true: confirms acknowledgement that shared accounts remove individual accountability, must be recorded in the Decision Register, and are audited
     *
     * @param bool|null $acknowledged
     *
     * @return self
     */
    public function setAcknowledged(?bool $acknowledged): self
    {
        $this->initialized['acknowledged'] = true;
        $this->acknowledged = $acknowledged;
        return $this;
    }
    /**
     * Required Decision Register reference documenting approval for this exception
     *
     * @return string|null
     */
    public function getDecisionRef(): ?string
    {
        return $this->decisionRef;
    }
    /**
     * Required Decision Register reference documenting approval for this exception
     *
     * @param string|null $decisionRef
     *
     * @return self
     */
    public function setDecisionRef(?string $decisionRef): self
    {
        $this->initialized['decisionRef'] = true;
        $this->decisionRef = $decisionRef;
        return $this;
    }
    /**
     * Optional notes or context for the audit trail
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * Optional notes or context for the audit trail
     *
     * @param string|null $reason
     *
     * @return self
     */
    public function setReason(?string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['dollarSchema' => ['$schema', 'getDollarSchema', 'setDollarSchema'], 'acknowledged' => ['acknowledged', 'getAcknowledged', 'setAcknowledged'], 'decisionRef' => ['decisionRef', 'getDecisionRef', 'setDecisionRef'], 'reason' => ['reason', 'getReason', 'setReason']];
    }
}