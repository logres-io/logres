<?php

namespace Logres\Generated\Model;

class AppUpdateDetailResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<AppUpdateAssetResponse>|null
     */
    public ?array $assets;
    /**
     * Whether the manifest carries the app config (extra.expoClient)
     *
     * @var bool|null
     */
    public ?bool $hasExpoClient;
    /**
     * @var int|null
     */
    public ?int $totalBytes;
    /**
     * @var AppUpdateResponse|null
     */
    public ?AppUpdateResponse $update;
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
     * @return list<AppUpdateAssetResponse>|null
     */
    public function getAssets(): ?array
    {
        return $this->assets ?? null;
    }
    /**
     * @param list<AppUpdateAssetResponse>|null $assets
     */
    public function setAssets(?array $assets): self
    {
        $this->assets = $assets;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHasExpoClient(): ?bool
    {
        return $this->hasExpoClient ?? null;
    }
    /**
     * @param bool|null $hasExpoClient
     */
    public function setHasExpoClient(?bool $hasExpoClient): self
    {
        $this->hasExpoClient = $hasExpoClient;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getTotalBytes(): ?int
    {
        return $this->totalBytes ?? null;
    }
    /**
     * @param int|null $totalBytes
     */
    public function setTotalBytes(?int $totalBytes): self
    {
        $this->totalBytes = $totalBytes;

        return $this;
    }
    /**
     * @return AppUpdateResponse|null
     */
    public function getUpdate(): ?\Logres\Generated\Model\AppUpdateResponse
    {
        return $this->update ?? null;
    }
    /**
     * @param AppUpdateResponse|null $update
     */
    public function setUpdate(?\Logres\Generated\Model\AppUpdateResponse $update): self
    {
        $this->update = $update;

        return $this;
    }
}