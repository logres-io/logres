<?php

namespace Logres\Generated\Model;

class StatementSummary
{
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
    public ?string $clientName;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $closedAt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var int|null
     */
    public ?int $lines;
    /**
     * @var string|null
     */
    public ?string $period;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
    public function getClientName(): ?string
    {
        return $this->clientName ?? null;
    }
    /**
     * @param string|null $clientName
     */
    public function setClientName(?string $clientName): self
    {
        $this->clientName = $clientName;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getClosedAt(): ?\DateTime
    {
        return $this->closedAt ?? null;
    }
    /**
     * @param \DateTime|null $closedAt
     */
    public function setClosedAt(?\DateTime $closedAt): self
    {
        $this->closedAt = $closedAt;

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
    public function getLines(): ?int
    {
        return $this->lines ?? null;
    }
    /**
     * @param int|null $lines
     */
    public function setLines(?int $lines): self
    {
        $this->lines = $lines;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPeriod(): ?string
    {
        return $this->period ?? null;
    }
    /**
     * @param string|null $period
     */
    public function setPeriod(?string $period): self
    {
        $this->period = $period;

        return $this;
    }
}