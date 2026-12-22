<?php

namespace Logres\Generated\Model;

class AppBinaryCheckResponse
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
    public ?int $count;
    /**
     * @var AppBinaryResponse|null
     */
    public ?AppBinaryResponse $newest;
    /**
     * A binary of this runtime version is published on the channel (any variant)
     *
     * @var bool|null
     */
    public ?bool $published;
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
    public function getCount(): ?int
    {
        return $this->count ?? null;
    }
    /**
     * @param int|null $count
     */
    public function setCount(?int $count): self
    {
        $this->count = $count;

        return $this;
    }
    /**
     * @return AppBinaryResponse|null
     */
    public function getNewest(): ?\Logres\Generated\Model\AppBinaryResponse
    {
        return $this->newest ?? null;
    }
    /**
     * @param AppBinaryResponse|null $newest
     */
    public function setNewest(?\Logres\Generated\Model\AppBinaryResponse $newest): self
    {
        $this->newest = $newest;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getPublished(): ?bool
    {
        return $this->published ?? null;
    }
    /**
     * @param bool|null $published
     */
    public function setPublished(?bool $published): self
    {
        $this->published = $published;

        return $this;
    }
}