<?php

namespace Logres\Generated\Model;

class MailLimitResponse
{
    /**
     * @var string|null
     */
    public ?string $action;
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * Absent: every client, each counted on its own
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $level;
    /**
     * @var int|null
     */
    public ?int $perDay;
    /**
     * @var int|null
     */
    public ?int $perHour;
    /**
     * @var int|null
     */
    public ?int $perMonth;
    /**
     * @var string|null
     */
    public ?string $subdomain;
    /**
     * @var string|null
     */
    public ?string $typeId;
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
    public function getAction(): ?string
    {
        return $this->action ?? null;
    }
    /**
     * @param string|null $action
     */
    public function setAction(?string $action): self
    {
        $this->action = $action;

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
    public function getLevel(): ?string
    {
        return $this->level ?? null;
    }
    /**
     * @param string|null $level
     */
    public function setLevel(?string $level): self
    {
        $this->level = $level;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPerDay(): ?int
    {
        return $this->perDay ?? null;
    }
    /**
     * @param int|null $perDay
     */
    public function setPerDay(?int $perDay): self
    {
        $this->perDay = $perDay;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPerHour(): ?int
    {
        return $this->perHour ?? null;
    }
    /**
     * @param int|null $perHour
     */
    public function setPerHour(?int $perHour): self
    {
        $this->perHour = $perHour;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPerMonth(): ?int
    {
        return $this->perMonth ?? null;
    }
    /**
     * @param int|null $perMonth
     */
    public function setPerMonth(?int $perMonth): self
    {
        $this->perMonth = $perMonth;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubdomain(): ?string
    {
        return $this->subdomain ?? null;
    }
    /**
     * @param string|null $subdomain
     */
    public function setSubdomain(?string $subdomain): self
    {
        $this->subdomain = $subdomain;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTypeId(): ?string
    {
        return $this->typeId ?? null;
    }
    /**
     * @param string|null $typeId
     */
    public function setTypeId(?string $typeId): self
    {
        $this->typeId = $typeId;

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