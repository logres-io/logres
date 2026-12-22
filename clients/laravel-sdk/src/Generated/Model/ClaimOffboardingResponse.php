<?php

namespace Logres\Generated\Model;

class ClaimOffboardingResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * With ACCEPTED: when it was first claimed
     *
     * @var \DateTime|null
     */
    public ?\DateTime $claimedAt;
    /**
     * ACCEPTED: purge; CANCELLED: the operator cancelled it, do not purge; UNKNOWN: no such offboarding of this application
     *
     * @var string|null
     */
    public ?string $result;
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
     * @return \DateTime|null
     */
    public function getClaimedAt(): ?\DateTime
    {
        return $this->claimedAt ?? null;
    }
    /**
     * @param \DateTime|null $claimedAt
     */
    public function setClaimedAt(?\DateTime $claimedAt): self
    {
        $this->claimedAt = $claimedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getResult(): ?string
    {
        return $this->result ?? null;
    }
    /**
     * @param string|null $result
     */
    public function setResult(?string $result): self
    {
        $this->result = $result;

        return $this;
    }
}