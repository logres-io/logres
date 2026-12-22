<?php

namespace Logres\Generated\Model;

class PublishAssetRequest
{
    /**
     * The extension the phone saves it under (png or .png): the expo export metadata's ext
     *
     * @var string|null
     */
    public ?string $fileExtension;
    /**
     * Lower-case hex SHA-256 of a stored file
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
    public function getFileExtension(): ?string
    {
        return $this->fileExtension ?? null;
    }
    /**
     * @param string|null $fileExtension
     */
    public function setFileExtension(?string $fileExtension): self
    {
        $this->fileExtension = $fileExtension;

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
}