<?php

namespace Logres\Generated\Model;

class VersionResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var int|null
     */
    public ?int $abi;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var mixed|null
     */
    public $describe;
    /**
     * @var string|null
     */
    public ?string $digest;
    /**
     * @var mixed|null
     */
    public $failure;
    /**
     * @var string|null
     */
    public ?string $functionId;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var int|null
     */
    public ?int $number;
    /**
     * @var string|null
     */
    public ?string $publishedBy;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $readyAt;
    /**
     * @var string|null
     */
    public ?string $runtime;
    /**
     * @var int|null
     */
    public ?int $sizeBytes;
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
     * @return int|null
     */
    public function getAbi(): ?int
    {
        return $this->abi ?? null;
    }
    /**
     * @param int|null $abi
     */
    public function setAbi(?int $abi): self
    {
        $this->abi = $abi;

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
     * @return mixed|null
     */
    public function getDescribe()
    {
        return $this->describe ?? null;
    }
    /**
     * @param mixed|null $describe
     */
    public function setDescribe($describe): self
    {
        $this->describe = $describe;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDigest(): ?string
    {
        return $this->digest ?? null;
    }
    /**
     * @param string|null $digest
     */
    public function setDigest(?string $digest): self
    {
        $this->digest = $digest;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getFailure()
    {
        return $this->failure ?? null;
    }
    /**
     * @param mixed|null $failure
     */
    public function setFailure($failure): self
    {
        $this->failure = $failure;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getFunctionId(): ?string
    {
        return $this->functionId ?? null;
    }
    /**
     * @param string|null $functionId
     */
    public function setFunctionId(?string $functionId): self
    {
        $this->functionId = $functionId;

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
     * @return int|null
     */
    public function getNumber(): ?int
    {
        return $this->number ?? null;
    }
    /**
     * @param int|null $number
     */
    public function setNumber(?int $number): self
    {
        $this->number = $number;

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
     * @return \DateTime|null
     */
    public function getReadyAt(): ?\DateTime
    {
        return $this->readyAt ?? null;
    }
    /**
     * @param \DateTime|null $readyAt
     */
    public function setReadyAt(?\DateTime $readyAt): self
    {
        $this->readyAt = $readyAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntime(): ?string
    {
        return $this->runtime ?? null;
    }
    /**
     * @param string|null $runtime
     */
    public function setRuntime(?string $runtime): self
    {
        $this->runtime = $runtime;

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