<?php

namespace Logres\Generated\Model;

class OffboardingResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $announcedAt;
    /**
     * The operator who announced it
     *
     * @var string|null
     */
    public ?string $announcedBy;
    /**
     * The application's code; absent when the application no longer exists
     *
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $cancelledAt;
    /**
     * @var string|null
     */
    public ?string $cancelledBy;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $claimedAt;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * When the platform removed the entitlement and the application's values for the client
     *
     * @var \DateTime|null
     */
    public ?\DateTime $entitlementRemovedAt;
    /**
     * The offboarding's id (cof_...)
     *
     * @var string|null
     */
    public ?string $id;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $keyDestroyedAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $noCopyAfter;
    /**
     * By when the application must have destroyed the client's data and key
     *
     * @var \DateTime|null
     */
    public ?\DateTime $offboardDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $purgeStartedAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $purgedAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $reportedAt;
    /**
     * @var string|null
     */
    public ?string $status;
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
    public function getAnnouncedAt(): ?\DateTime
    {
        return $this->announcedAt ?? null;
    }
    /**
     * @param \DateTime|null $announcedAt
     */
    public function setAnnouncedAt(?\DateTime $announcedAt): self
    {
        $this->announcedAt = $announcedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAnnouncedBy(): ?string
    {
        return $this->announcedBy ?? null;
    }
    /**
     * @param string|null $announcedBy
     */
    public function setAnnouncedBy(?string $announcedBy): self
    {
        $this->announcedBy = $announcedBy;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationId(): ?string
    {
        return $this->applicationId ?? null;
    }
    /**
     * @param string|null $applicationId
     */
    public function setApplicationId(?string $applicationId): self
    {
        $this->applicationId = $applicationId;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getCancelledAt(): ?\DateTime
    {
        return $this->cancelledAt ?? null;
    }
    /**
     * @param \DateTime|null $cancelledAt
     */
    public function setCancelledAt(?\DateTime $cancelledAt): self
    {
        $this->cancelledAt = $cancelledAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCancelledBy(): ?string
    {
        return $this->cancelledBy ?? null;
    }
    /**
     * @param string|null $cancelledBy
     */
    public function setCancelledBy(?string $cancelledBy): self
    {
        $this->cancelledBy = $cancelledBy;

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
     * @return \DateTime|null
     */
    public function getEntitlementRemovedAt(): ?\DateTime
    {
        return $this->entitlementRemovedAt ?? null;
    }
    /**
     * @param \DateTime|null $entitlementRemovedAt
     */
    public function setEntitlementRemovedAt(?\DateTime $entitlementRemovedAt): self
    {
        $this->entitlementRemovedAt = $entitlementRemovedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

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
    public function getOffboardDate(): ?\DateTime
    {
        return $this->offboardDate ?? null;
    }
    /**
     * @param \DateTime|null $offboardDate
     */
    public function setOffboardDate(?\DateTime $offboardDate): self
    {
        $this->offboardDate = $offboardDate;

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