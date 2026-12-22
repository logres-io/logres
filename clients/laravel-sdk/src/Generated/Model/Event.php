<?php

namespace Logres\Generated\Model;

class Event
{
    /**
     * @var string|null
     */
    public ?string $causationId;
    /**
     * @var string|null
     */
    public ?string $contentType;
    /**
     * @var string|null
     */
    public ?string $correlationId;
    /**
     * @var string|null
     */
    public ?string $dedupId;
    /**
     * @var string|null
     */
    public ?string $messageGroup;
    /**
     * @var string|null
     */
    public ?string $source;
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
     * @return string|null
     */
    public function getCausationId(): ?string
    {
        return $this->causationId ?? null;
    }
    /**
     * @param string|null $causationId
     */
    public function setCausationId(?string $causationId): self
    {
        $this->causationId = $causationId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getContentType(): ?string
    {
        return $this->contentType ?? null;
    }
    /**
     * @param string|null $contentType
     */
    public function setContentType(?string $contentType): self
    {
        $this->contentType = $contentType;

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
     * @return string|null
     */
    public function getDedupId(): ?string
    {
        return $this->dedupId ?? null;
    }
    /**
     * @param string|null $dedupId
     */
    public function setDedupId(?string $dedupId): self
    {
        $this->dedupId = $dedupId;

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