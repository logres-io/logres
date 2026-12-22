<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class Failure implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * How many of the payload's records were read before it failed
     *
     * @var int|null
     */
    public ?int $afterRecords;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $at;
    /**
     * payload (the default): a record or payload the runtime could not take. rejected: the platform refused the runtime's jobs request permanently; the ingestion shows it as a notice until someone dismisses it.
     *
     * @var string|null
     */
    public ?string $category;
    /**
     * The start of what it failed on; the platform keeps it only for an ingestion that keeps failed payloads
     *
     * @var string|null
     */
    public ?string $excerpt;
    /**
     * @var string|null
     */
    public ?string $ingestionId;
    /**
     * @var string|null
     */
    public ?string $kind;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * @var int|null
     */
    public ?int $version;
    public function definedProperties(): array
    {
        return ['afterRecords' => 'afterRecords', 'at' => 'at', 'category' => 'category', 'excerpt' => 'excerpt', 'ingestionId' => 'ingestionId', 'kind' => 'kind', 'message' => 'message', 'version' => 'version'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getAfterRecords(): ?int
    {
        return $this->afterRecords ?? null;
    }
    /**
     * @param int|null $afterRecords
     */
    public function setAfterRecords(?int $afterRecords): self
    {
        $this->afterRecords = $afterRecords;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getAt(): ?\DateTime
    {
        return $this->at ?? null;
    }
    /**
     * @param \DateTime|null $at
     */
    public function setAt(?\DateTime $at): self
    {
        $this->at = $at;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCategory(): ?string
    {
        return $this->category ?? null;
    }
    /**
     * @param string|null $category
     */
    public function setCategory(?string $category): self
    {
        $this->category = $category;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getExcerpt(): ?string
    {
        return $this->excerpt ?? null;
    }
    /**
     * @param string|null $excerpt
     */
    public function setExcerpt(?string $excerpt): self
    {
        $this->excerpt = $excerpt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIngestionId(): ?string
    {
        return $this->ingestionId ?? null;
    }
    /**
     * @param string|null $ingestionId
     */
    public function setIngestionId(?string $ingestionId): self
    {
        $this->ingestionId = $ingestionId;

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