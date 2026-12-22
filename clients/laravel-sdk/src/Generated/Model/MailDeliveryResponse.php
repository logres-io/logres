<?php

namespace Logres\Generated\Model;

class MailDeliveryResponse
{
    /**
     * @var int|null
     */
    public ?int $attempts;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $bouncedAt;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $deliveredAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $droppedAt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $lastError;
    /**
     * @var string|null
     */
    public ?string $messageId;
    /**
     * @var string|null
     */
    public ?string $provider;
    /**
     * @var string|null
     */
    public ?string $reason;
    /**
     * @var string|null
     */
    public ?string $recipient;
    /**
     * @var string|null
     */
    public ?string $reference;
    /**
     * @var string|null
     */
    public ?string $role;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $sentAt;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var string|null
     */
    public ?string $subject;
    /**
     * @var string|null
     */
    public ?string $type;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getAttempts(): ?int
    {
        return $this->attempts ?? null;
    }
    /**
     * @param int|null $attempts
     */
    public function setAttempts(?int $attempts): self
    {
        $this->attempts = $attempts;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getBouncedAt(): ?\DateTime
    {
        return $this->bouncedAt ?? null;
    }
    /**
     * @param \DateTime|null $bouncedAt
     */
    public function setBouncedAt(?\DateTime $bouncedAt): self
    {
        $this->bouncedAt = $bouncedAt;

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
     * @return \DateTime|null
     */
    public function getDeliveredAt(): ?\DateTime
    {
        return $this->deliveredAt ?? null;
    }
    /**
     * @param \DateTime|null $deliveredAt
     */
    public function setDeliveredAt(?\DateTime $deliveredAt): self
    {
        $this->deliveredAt = $deliveredAt;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getDroppedAt(): ?\DateTime
    {
        return $this->droppedAt ?? null;
    }
    /**
     * @param \DateTime|null $droppedAt
     */
    public function setDroppedAt(?\DateTime $droppedAt): self
    {
        $this->droppedAt = $droppedAt;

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
    public function getLastError(): ?string
    {
        return $this->lastError ?? null;
    }
    /**
     * @param string|null $lastError
     */
    public function setLastError(?string $lastError): self
    {
        $this->lastError = $lastError;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMessageId(): ?string
    {
        return $this->messageId ?? null;
    }
    /**
     * @param string|null $messageId
     */
    public function setMessageId(?string $messageId): self
    {
        $this->messageId = $messageId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getProvider(): ?string
    {
        return $this->provider ?? null;
    }
    /**
     * @param string|null $provider
     */
    public function setProvider(?string $provider): self
    {
        $this->provider = $provider;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason ?? null;
    }
    /**
     * @param string|null $reason
     */
    public function setReason(?string $reason): self
    {
        $this->reason = $reason;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRecipient(): ?string
    {
        return $this->recipient ?? null;
    }
    /**
     * @param string|null $recipient
     */
    public function setRecipient(?string $recipient): self
    {
        $this->recipient = $recipient;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getReference(): ?string
    {
        return $this->reference ?? null;
    }
    /**
     * @param string|null $reference
     */
    public function setReference(?string $reference): self
    {
        $this->reference = $reference;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRole(): ?string
    {
        return $this->role ?? null;
    }
    /**
     * @param string|null $role
     */
    public function setRole(?string $role): self
    {
        $this->role = $role;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getSentAt(): ?\DateTime
    {
        return $this->sentAt ?? null;
    }
    /**
     * @param \DateTime|null $sentAt
     */
    public function setSentAt(?\DateTime $sentAt): self
    {
        $this->sentAt = $sentAt;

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
     * @return string|null
     */
    public function getSubject(): ?string
    {
        return $this->subject ?? null;
    }
    /**
     * @param string|null $subject
     */
    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type ?? null;
    }
    /**
     * @param string|null $type
     */
    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }
}