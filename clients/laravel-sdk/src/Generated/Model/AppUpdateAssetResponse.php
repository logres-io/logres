<?php

namespace Logres\Generated\Model;

class AppUpdateAssetResponse
{
    /**
     * @var string|null
     */
    public ?string $contentType;
    /**
     * @var string|null
     */
    public ?string $fileExtension;
    /**
     * @var bool|null
     */
    public ?bool $isLaunchAsset;
    /**
     * The manifest key (the file's MD5)
     *
     * @var string|null
     */
    public ?string $key;
    /**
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
     * @return bool|null
     */
    public function getIsLaunchAsset(): ?bool
    {
        return $this->isLaunchAsset ?? null;
    }
    /**
     * @param bool|null $isLaunchAsset
     */
    public function setIsLaunchAsset(?bool $isLaunchAsset): self
    {
        $this->isLaunchAsset = $isLaunchAsset;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getKey(): ?string
    {
        return $this->key ?? null;
    }
    /**
     * @param string|null $key
     */
    public function setKey(?string $key): self
    {
        $this->key = $key;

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