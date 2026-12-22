<?php

namespace Logres\Generated\Model;

class AppUpdateResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $appKey;
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * Only in a publish's answer: how many binaries of this runtime version are published on the channel (0: no phone installed from this platform runs it)
     *
     * @var int|null
     */
    public ?int $binariesOnBranch;
    /**
     * @var string|null
     */
    public ?string $channel;
    /**
     * The manifest's createdAt or the rollback's commitTime
     *
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $kind;
    /**
     * servedPercent > 0
     *
     * @var bool|null
     */
    public ?bool $live;
    /**
     * The manifest's UUID (updates only)
     *
     * @var string|null
     */
    public ?string $manifestId;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * @var string|null
     */
    public ?string $platform;
    /**
     * The principal that published it
     *
     * @var string|null
     */
    public ?string $publishedBy;
    /**
     * @var string|null
     */
    public ?string $publishedByName;
    /**
     * @var string|null
     */
    public ?string $republishedFrom;
    /**
     * @var int|null
     */
    public ?int $rolloutPercent;
    /**
     * @var string|null
     */
    public ?string $runtimeVersion;
    /**
     * Share of the branch's phones this row is served to now: the newest row its rollout, the one before it the rest while the newest is partial, any other 0
     *
     * @var int|null
     */
    public ?int $servedPercent;
    /**
     * @var string|null
     */
    public ?string $sourceCommit;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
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
     * @return string|null
     */
    public function getAppKey(): ?string
    {
        return $this->appKey ?? null;
    }
    /**
     * @param string|null $appKey
     */
    public function setAppKey(?string $appKey): self
    {
        $this->appKey = $appKey;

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
     * @return int|null
     */
    public function getBinariesOnBranch(): ?int
    {
        return $this->binariesOnBranch ?? null;
    }
    /**
     * @param int|null $binariesOnBranch
     */
    public function setBinariesOnBranch(?int $binariesOnBranch): self
    {
        $this->binariesOnBranch = $binariesOnBranch;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getChannel(): ?string
    {
        return $this->channel ?? null;
    }
    /**
     * @param string|null $channel
     */
    public function setChannel(?string $channel): self
    {
        $this->channel = $channel;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt ?? null;
    }
    /**
     * @param \DateTime|null $createdAt
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;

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
     * @return string|null
     */
    public function getKind(): ?string
    {
        return $this->kind ?? null;
    }
    /**
     * @param string|null $kind
     */
    public function setKind(?string $kind): self
    {
        $this->kind = $kind;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getLive(): ?bool
    {
        return $this->live ?? null;
    }
    /**
     * @param bool|null $live
     */
    public function setLive(?bool $live): self
    {
        $this->live = $live;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getManifestId(): ?string
    {
        return $this->manifestId ?? null;
    }
    /**
     * @param string|null $manifestId
     */
    public function setManifestId(?string $manifestId): self
    {
        $this->manifestId = $manifestId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message ?? null;
    }
    /**
     * @param string|null $message
     */
    public function setMessage(?string $message): self
    {
        $this->message = $message;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPlatform(): ?string
    {
        return $this->platform ?? null;
    }
    /**
     * @param string|null $platform
     */
    public function setPlatform(?string $platform): self
    {
        $this->platform = $platform;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPublishedBy(): ?string
    {
        return $this->publishedBy ?? null;
    }
    /**
     * @param string|null $publishedBy
     */
    public function setPublishedBy(?string $publishedBy): self
    {
        $this->publishedBy = $publishedBy;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPublishedByName(): ?string
    {
        return $this->publishedByName ?? null;
    }
    /**
     * @param string|null $publishedByName
     */
    public function setPublishedByName(?string $publishedByName): self
    {
        $this->publishedByName = $publishedByName;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRepublishedFrom(): ?string
    {
        return $this->republishedFrom ?? null;
    }
    /**
     * @param string|null $republishedFrom
     */
    public function setRepublishedFrom(?string $republishedFrom): self
    {
        $this->republishedFrom = $republishedFrom;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRolloutPercent(): ?int
    {
        return $this->rolloutPercent ?? null;
    }
    /**
     * @param int|null $rolloutPercent
     */
    public function setRolloutPercent(?int $rolloutPercent): self
    {
        $this->rolloutPercent = $rolloutPercent;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntimeVersion(): ?string
    {
        return $this->runtimeVersion ?? null;
    }
    /**
     * @param string|null $runtimeVersion
     */
    public function setRuntimeVersion(?string $runtimeVersion): self
    {
        $this->runtimeVersion = $runtimeVersion;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getServedPercent(): ?int
    {
        return $this->servedPercent ?? null;
    }
    /**
     * @param int|null $servedPercent
     */
    public function setServedPercent(?int $servedPercent): self
    {
        $this->servedPercent = $servedPercent;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSourceCommit(): ?string
    {
        return $this->sourceCommit ?? null;
    }
    /**
     * @param string|null $sourceCommit
     */
    public function setSourceCommit(?string $sourceCommit): self
    {
        $this->sourceCommit = $sourceCommit;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt ?? null;
    }
    /**
     * @param \DateTime|null $updatedAt
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}