<?php

namespace Logres\Generated\Model;

class PublishBinaryResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var AppBinaryResponse|null
     */
    public ?AppBinaryResponse $binary;
    /**
     * false when this file was already published to this channel and variant (nothing changed)
     *
     * @var bool|null
     */
    public ?bool $created;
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
     * @return AppBinaryResponse|null
     */
    public function getBinary(): ?\Logres\Generated\Model\AppBinaryResponse
    {
        return $this->binary ?? null;
    }
    /**
     * @param AppBinaryResponse|null $binary
     */
    public function setBinary(?\Logres\Generated\Model\AppBinaryResponse $binary): self
    {
        $this->binary = $binary;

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
}