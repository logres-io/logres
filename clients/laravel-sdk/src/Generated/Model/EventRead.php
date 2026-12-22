<?php

namespace Logres\Generated\Model;

class EventRead
{
    /**
     * @var string|null
     */
    public ?string $aggregate;
    /**
     * @var string|null
     */
    public ?string $application;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * True when a list left the data out because it is held in the payload store; the event's detail route returns it. Absent otherwise.
     *
     * @var bool|null
     */
    public ?bool $dataOffloaded;
    /**
     * The data's length in bytes, whether it is held in the database or in the payload store. Absent when the event has no data.
     *
     * @var int|null
     */
    public ?int $dataSize;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $messageGroup;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $projectedAt;
    /**
     * @var string|null
     */
    public ?string $source;
    /**
     * @var string|null
     */
    public ?string $subdomain;
    /**
     * @var string|null
     */
    public ?string $subject;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $time;
    /**
     * @var string|null
     */
    public ?string $type;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAggregate(): ?string
    {
        return $this->aggregate ?? null;
    }
    /**
     * @param string|null $aggregate
     */
    public function setAggregate(?string $aggregate): self
    {
        $this->aggregate = $aggregate;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplication(): ?string
    {
        return $this->application ?? null;
    }
    /**
     * @param string|null $application
     */
    public function setApplication(?string $application): self
    {
        $this->application = $application;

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
    public function getCorrelationId(): ?string
    {
        return $this->correlationId ?? null;
    }
    /**
     * @param string|null $correlationId
     */
    public function setCorrelationId(?string $correlationId): self
    {
        $this->correlationId = $correlationId;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getDataOffloaded(): ?bool
    {
        return $this->dataOffloaded ?? null;
    }
    /**
     * @param bool|null $dataOffloaded
     */
    public function setDataOffloaded(?bool $dataOffloaded): self
    {
        $this->dataOffloaded = $dataOffloaded;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getDataSize(): ?int
    {
        return $this->dataSize ?? null;
    }
    /**
     * @param int|null $dataSize
     */
    public function setDataSize(?int $dataSize): self
    {
        $this->dataSize = $dataSize;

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
    public function getMessageGroup(): ?string
    {
        return $this->messageGroup ?? null;
    }
    /**
     * @param string|null $messageGroup
     */
    public function setMessageGroup(?string $messageGroup): self
    {
        $this->messageGroup = $messageGroup;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getProjectedAt(): ?\DateTime
    {
        return $this->projectedAt ?? null;
    }
    /**
     * @param \DateTime|null $projectedAt
     */
    public function setProjectedAt(?\DateTime $projectedAt): self
    {
        $this->projectedAt = $projectedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source ?? null;
    }
    /**
     * @param string|null $source
     */
    public function setSource(?string $source): self
    {
        $this->source = $source;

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
     * @return \DateTime|null
     */
    public function getTime(): ?\DateTime
    {
        return $this->time ?? null;
    }
    /**
     * @param \DateTime|null $time
     */
    public function setTime(?\DateTime $time): self
    {
        $this->time = $time;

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