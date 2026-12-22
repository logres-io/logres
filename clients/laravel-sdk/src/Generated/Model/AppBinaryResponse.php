<?php

namespace Logres\Generated\Model;

class AppBinaryResponse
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
     * @var string|null
     */
    public ?string $channel;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var AppBinaryFactsResponse|null
     */
    public ?AppBinaryFactsResponse $facts;
    /**
     * The name it downloads under
     *
     * @var string|null
     */
    public ?string $fileName;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * The newest (highest version code) binary of its channel and variant: what an install link gives
     *
     * @var bool|null
     */
    public ?bool $newest;
    /**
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
    public ?string $sha256;
    /**
     * @var int|null
     */
    public ?int $sizeBytes;
    /**
     * @var string|null
     */
    public ?string $sourceCommit;
    /**
     * @var string|null
     */
    public ?string $variant;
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
     * @return AppBinaryFactsResponse|null
     */
    public function getFacts(): ?\Logres\Generated\Model\AppBinaryFactsResponse
    {
        return $this->facts ?? null;
    }
    /**
     * @param AppBinaryFactsResponse|null $facts
     */
    public function setFacts(?\Logres\Generated\Model\AppBinaryFactsResponse $facts): self
    {
        $this->facts = $facts;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getFileName(): ?string
    {
        return $this->fileName ?? null;
    }
    /**
     * @param string|null $fileName
     */
    public function setFileName(?string $fileName): self
    {
        $this->fileName = $fileName;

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
     * @return bool|null
     */
    public function getNewest(): ?bool
    {
        return $this->newest ?? null;
    }
    /**
     * @param bool|null $newest
     */
    public function setNewest(?bool $newest): self
    {
        $this->newest = $newest;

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
    public function getSha256(): ?string
    {
        return $this->sha256 ?? null;
    }
    /**
     * @param string|null $sha256
     */
    public function setSha256(?string $sha256): self
    {
        $this->sha256 = $sha256;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSizeBytes(): ?int
    {
        return $this->sizeBytes ?? null;
    }
    /**
     * @param int|null $sizeBytes
     */
    public function setSizeBytes(?int $sizeBytes): self
    {
        $this->sizeBytes = $sizeBytes;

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
     * @return string|null
     */
    public function getVariant(): ?string
    {
        return $this->variant ?? null;
    }
    /**
     * @param string|null $variant
     */
    public function setVariant(?string $variant): self
    {
        $this->variant = $variant;

        return $this;
    }
}