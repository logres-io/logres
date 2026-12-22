<?php

namespace Logres\Generated\Model;

class AppBinaryFileResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * false when the application had already uploaded this file
     *
     * @var bool|null
     */
    public ?bool $created;
    /**
     * @var AppBinaryFactsResponse|null
     */
    public ?AppBinaryFactsResponse $facts;
    /**
     * @var string|null
     */
    public ?string $sha256;
    /**
     * @var int|null
     */
    public ?int $sizeBytes;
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
     * @return bool|null
     */
    public function getCreated(): ?bool
    {
        return $this->created ?? null;
    }
    /**
     * @param bool|null $created
     */
    public function setCreated(?bool $created): self
    {
        $this->created = $created;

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
}