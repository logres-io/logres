<?php

namespace Logres\Generated\Model;

class ReportOffboardingResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * When the platform recorded the report; a repeat answers the first
     *
     * @var \DateTime|null
     */
    public ?\DateTime $reportedAt;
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
    public function getReportedAt(): ?\DateTime
    {
        return $this->reportedAt ?? null;
    }
    /**
     * @param \DateTime|null $reportedAt
     */
    public function setReportedAt(?\DateTime $reportedAt): self
    {
        $this->reportedAt = $reportedAt;

        return $this;
    }
}