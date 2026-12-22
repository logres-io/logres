<?php

namespace Logres\Generated\Model;

class IngestionSecretFetchResponse
{
    /**
     * How many times this runtime has fetched it
     *
     * @var int|null
     */
    public ?int $fetchCount;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastFetchedAt;
    /**
     * The runtime's service account that made it
     *
     * @var string|null
     */
    public ?string $principalId;
    /**
     * @var string|null
     */
    public ?string $runtimeId;
    /**
     * The live version the last fetch was made under
     *
     * @var int|null
     */
    public ?int $version;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getFetchCount(): ?int
    {
        return $this->fetchCount ?? null;
    }
    /**
     * @param int|null $fetchCount
     */
    public function setFetchCount(?int $fetchCount): self
    {
        $this->fetchCount = $fetchCount;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getLastFetchedAt(): ?\DateTime
    {
        return $this->lastFetchedAt ?? null;
    }
    /**
     * @param \DateTime|null $lastFetchedAt
     */
    public function setLastFetchedAt(?\DateTime $lastFetchedAt): self
    {
        $this->lastFetchedAt = $lastFetchedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPrincipalId(): ?string
    {
        return $this->principalId ?? null;
    }
    /**
     * @param string|null $principalId
     */
    public function setPrincipalId(?string $principalId): self
    {
        $this->principalId = $principalId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntimeId(): ?string
    {
        return $this->runtimeId ?? null;
    }
    /**
     * @param string|null $runtimeId
     */
    public function setRuntimeId(?string $runtimeId): self
    {
        $this->runtimeId = $runtimeId;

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
}