<?php

namespace Logres\Generated\Model;

class IngestionResponse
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
    public ?string $applicationCode;
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $clientIdentifier;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var IngestionConfigStatus|null
     */
    public ?IngestionConfigStatus $config;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * Keep the first 2 KB of a payload that failed. Off unless the client has agreed.
     *
     * @var bool|null
     */
    public ?bool $keepFailedPayloads;
    /**
     * The newest undismissed notice's message
     *
     * @var string|null
     */
    public ?string $latestNotice;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $latestNoticeAt;
    /**
     * @var int|null
     */
    public ?int $latestVersion;
    /**
     * Id of the set that owns the ingestion; it is read-only until the set is released
     *
     * @var string|null
     */
    public ?string $managedBy;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * Undismissed notices: rejected failures (GET .../failures?category=rejected&undismissed=true)
     *
     * @var int|null
     */
    public ?int $notices;
    /**
     * Set while a running ingestion runs nowhere: 'no runtime carries this kind', or, for a polled source, 'not running: no runtime has held it since <RFC 3339 time>' once no runtime has held its lease for a lease and two minutes
     *
     * @var string|null
     */
    public ?string $runtimeNotice;
    /**
     * @var IngestionSaveOutcome|null
     */
    public ?IngestionSaveOutcome $save;
    /**
     * @var SignatureVerification|null
     */
    public ?SignatureVerification $signatureVerification;
    /**
     * Where the data comes from: {kind: http|sftp|s3|sqs|rabbitmq|database-poll|api-poll|custom, ...}
     *
     * @var mixed|null
     */
    public $source;
    /**
     * How a payload becomes records: {kind: none|csv|json|xml, ...}
     *
     * @var mixed|null
     */
    public $split;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var Target|null
     */
    public ?Target $target;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var int|null
     */
    public ?int $version;
    /**
     * What the definition says that will not run as meant, such as an sftp source that neither names the server's host key nor accepts any
     *
     * @var list<string>|null
     */
    public ?array $warnings;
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
    public function getClientIdentifier(): ?string
    {
        return $this->clientIdentifier ?? null;
    }
    /**
     * @param string|null $clientIdentifier
     */
    public function setClientIdentifier(?string $clientIdentifier): self
    {
        $this->clientIdentifier = $clientIdentifier;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

        return $this;
    }
    /**
     * @return IngestionConfigStatus|null
     */
    public function getConfig(): ?\Logres\Generated\Model\IngestionConfigStatus
    {
        return $this->config ?? null;
    }
    /**
     * @param IngestionConfigStatus|null $config
     */
    public function setConfig(?\Logres\Generated\Model\IngestionConfigStatus $config): self
    {
        $this->config = $config;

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
     * @return bool|null
     */
    public function getKeepFailedPayloads(): ?bool
    {
        return $this->keepFailedPayloads ?? null;
    }
    /**
     * @param bool|null $keepFailedPayloads
     */
    public function setKeepFailedPayloads(?bool $keepFailedPayloads): self
    {
        $this->keepFailedPayloads = $keepFailedPayloads;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLatestNotice(): ?string
    {
        return $this->latestNotice ?? null;
    }
    /**
     * @param string|null $latestNotice
     */
    public function setLatestNotice(?string $latestNotice): self
    {
        $this->latestNotice = $latestNotice;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getLatestNoticeAt(): ?\DateTime
    {
        return $this->latestNoticeAt ?? null;
    }
    /**
     * @param \DateTime|null $latestNoticeAt
     */
    public function setLatestNoticeAt(?\DateTime $latestNoticeAt): self
    {
        $this->latestNoticeAt = $latestNoticeAt;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getLatestVersion(): ?int
    {
        return $this->latestVersion ?? null;
    }
    /**
     * @param int|null $latestVersion
     */
    public function setLatestVersion(?int $latestVersion): self
    {
        $this->latestVersion = $latestVersion;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getManagedBy(): ?string
    {
        return $this->managedBy ?? null;
    }
    /**
     * @param string|null $managedBy
     */
    public function setManagedBy(?string $managedBy): self
    {
        $this->managedBy = $managedBy;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getNotices(): ?int
    {
        return $this->notices ?? null;
    }
    /**
     * @param int|null $notices
     */
    public function setNotices(?int $notices): self
    {
        $this->notices = $notices;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntimeNotice(): ?string
    {
        return $this->runtimeNotice ?? null;
    }
    /**
     * @param string|null $runtimeNotice
     */
    public function setRuntimeNotice(?string $runtimeNotice): self
    {
        $this->runtimeNotice = $runtimeNotice;

        return $this;
    }
    /**
     * @return IngestionSaveOutcome|null
     */
    public function getSave(): ?\Logres\Generated\Model\IngestionSaveOutcome
    {
        return $this->save ?? null;
    }
    /**
     * @param IngestionSaveOutcome|null $save
     */
    public function setSave(?\Logres\Generated\Model\IngestionSaveOutcome $save): self
    {
        $this->save = $save;

        return $this;
    }
    /**
     * @return SignatureVerification|null
     */
    public function getSignatureVerification(): ?\Logres\Generated\Model\SignatureVerification
    {
        return $this->signatureVerification ?? null;
    }
    /**
     * @param SignatureVerification|null $signatureVerification
     */
    public function setSignatureVerification(?\Logres\Generated\Model\SignatureVerification $signatureVerification): self
    {
        $this->signatureVerification = $signatureVerification;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getSource()
    {
        return $this->source ?? null;
    }
    /**
     * @param mixed|null $source
     */
    public function setSource($source): self
    {
        $this->source = $source;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getSplit()
    {
        return $this->split ?? null;
    }
    /**
     * @param mixed|null $split
     */
    public function setSplit($split): self
    {
        $this->split = $split;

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
    /**
     * @return Target|null
     */
    public function getTarget(): ?\Logres\Generated\Model\Target
    {
        return $this->target ?? null;
    }
    /**
     * @param Target|null $target
     */
    public function setTarget(?\Logres\Generated\Model\Target $target): self
    {
        $this->target = $target;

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
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version ?? null;
    }
    /**
     * @param int|null $version
     */
    public function setVersion(?int $version): self
    {
        $this->version = $version;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getWarnings(): ?array
    {
        return $this->warnings ?? null;
    }
    /**
     * @param list<string>|null $warnings
     */
    public function setWarnings(?array $warnings): self
    {
        $this->warnings = $warnings;

        return $this;
    }
}