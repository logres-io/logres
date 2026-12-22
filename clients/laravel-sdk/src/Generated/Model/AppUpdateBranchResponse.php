<?php

namespace Logres\Generated\Model;

class AppUpdateBranchResponse
{
    /**
     * @var string|null
     */
    public ?string $appKey;
    /**
     * @var string|null
     */
    public ?string $channel;
    /**
     * @var AppUpdateResponse|null
     */
    public ?AppUpdateResponse $current;
    /**
     * @var string|null
     */
    public ?string $platform;
    /**
     * @var AppUpdateResponse|null
     */
    public ?AppUpdateResponse $previous;
    /**
     * @var string|null
     */
    public ?string $runtimeVersion;
    /**
     * @var int|null
     */
    public ?int $updateCount;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAppKey(): ?string
    {
        return $this->appKey ?? null;
    }
    /**
     * @param string|null $appKey
     */
    public function setAppKey(?string $appKey): self
    {
        $this->appKey = $appKey;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getChannel(): ?string
    {
        return $this->channel ?? null;
    }
    /**
     * @param string|null $channel
     */
    public function setChannel(?string $channel): self
    {
        $this->channel = $channel;

        return $this;
    }
    /**
     * @return AppUpdateResponse|null
     */
    public function getCurrent(): ?\Logres\Generated\Model\AppUpdateResponse
    {
        return $this->current ?? null;
    }
    /**
     * @param AppUpdateResponse|null $current
     */
    public function setCurrent(?\Logres\Generated\Model\AppUpdateResponse $current): self
    {
        $this->current = $current;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPlatform(): ?string
    {
        return $this->platform ?? null;
    }
    /**
     * @param string|null $platform
     */
    public function setPlatform(?string $platform): self
    {
        $this->platform = $platform;

        return $this;
    }
    /**
     * @return AppUpdateResponse|null
     */
    public function getPrevious(): ?\Logres\Generated\Model\AppUpdateResponse
    {
        return $this->previous ?? null;
    }
    /**
     * @param AppUpdateResponse|null $previous
     */
    public function setPrevious(?\Logres\Generated\Model\AppUpdateResponse $previous): self
    {
        $this->previous = $previous;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntimeVersion(): ?string
    {
        return $this->runtimeVersion ?? null;
    }
    /**
     * @param string|null $runtimeVersion
     */
    public function setRuntimeVersion(?string $runtimeVersion): self
    {
        $this->runtimeVersion = $runtimeVersion;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getUpdateCount(): ?int
    {
        return $this->updateCount ?? null;
    }
    /**
     * @param int|null $updateCount
     */
    public function setUpdateCount(?int $updateCount): self
    {
        $this->updateCount = $updateCount;

        return $this;
    }
}