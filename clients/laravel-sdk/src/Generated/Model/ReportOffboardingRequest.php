<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class ReportOffboardingRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * When the client's data key was destroyed; absent when the application held none
     *
     * @var \DateTime|null
     */
    public ?\DateTime $keyDestroyedAt;
    /**
     * After this no copy of the data remains (backups included)
     *
     * @var \DateTime|null
     */
    public ?\DateTime $noCopyAfter;
    /**
     * When the purge began
     *
     * @var \DateTime|null
     */
    public ?\DateTime $purgeStartedAt;
    /**
     * When the last of the client's rows was removed
     *
     * @var \DateTime|null
     */
    public ?\DateTime $purgedAt;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'keyDestroyedAt' => 'keyDestroyedAt', 'noCopyAfter' => 'noCopyAfter', 'purgeStartedAt' => 'purgeStartedAt', 'purgedAt' => 'purgedAt'];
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
     * @return \DateTime|null
     */
    public function getKeyDestroyedAt(): ?\DateTime
    {
        return $this->keyDestroyedAt ?? null;
    }
    /**
     * @param \DateTime|null $keyDestroyedAt
     */
    public function setKeyDestroyedAt(?\DateTime $keyDestroyedAt): self
    {
        $this->keyDestroyedAt = $keyDestroyedAt;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getNoCopyAfter(): ?\DateTime
    {
        return $this->noCopyAfter ?? null;
    }
    /**
     * @param \DateTime|null $noCopyAfter
     */
    public function setNoCopyAfter(?\DateTime $noCopyAfter): self
    {
        $this->noCopyAfter = $noCopyAfter;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getPurgeStartedAt(): ?\DateTime
    {
        return $this->purgeStartedAt ?? null;
    }
    /**
     * @param \DateTime|null $purgeStartedAt
     */
    public function setPurgeStartedAt(?\DateTime $purgeStartedAt): self
    {
        $this->purgeStartedAt = $purgeStartedAt;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getPurgedAt(): ?\DateTime
    {
        return $this->purgedAt ?? null;
    }
    /**
     * @param \DateTime|null $purgedAt
     */
    public function setPurgedAt(?\DateTime $purgedAt): self
    {
        $this->purgedAt = $purgedAt;

        return $this;
    }
}