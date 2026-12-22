<?php

namespace Logres\Generated\Model;

class PublishLaunchAssetRequest
{
    /**
     * Lower-case hex SHA-256 of the stored bundle (the expo export metadata's bundle)
     *
     * @var string|null
     */
    public ?string $sha256;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
}