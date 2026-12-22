<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class PublishUpdateRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The phone app (lower-case letters, digits, hyphens; at most 40)
     *
     * @var string|null
     */
    public ?string $appKey;
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * Every other file, in the export's order
     *
     * @var list<PublishAssetRequest>|null
     */
    public ?array $assets;
    /**
     * The channel the app sends in its expo-channel-name header
     *
     * @var string|null
     */
    public ?string $channel;
    /**
     * The public app config (npx expo config --type public --json), served as the manifest's extra.expoClient
     *
     * @var mixed|null
     */
    public $expoClient;
    /**
     * @var PublishLaunchAssetRequest|null
     */
    public ?PublishLaunchAssetRequest $launchAsset;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * @var string|null
     */
    public ?string $platform;
    /**
     * Refuse (409 NO_BINARY_FOR_RUNTIME_VERSION) unless a binary of this runtime version is published on the channel; default false
     *
     * @var bool|null
     */
    public ?bool $requireBinary;
    /**
     * Share of the branch's phones that receive it; omitted is 100
     *
     * @var int|null
     */
    public ?int $rolloutPercent;
    /**
     * The runtime version of the binaries this update is for
     *
     * @var string|null
     */
    public ?string $runtimeVersion;
    /**
     * @var string|null
     */
    public ?string $sourceCommit;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'appKey' => 'appKey', 'applicationCode' => 'applicationCode', 'assets' => 'assets', 'channel' => 'channel', 'expoClient' => 'expoClient', 'launchAsset' => 'launchAsset', 'message' => 'message', 'platform' => 'platform', 'requireBinary' => 'requireBinary', 'rolloutPercent' => 'rolloutPercent', 'runtimeVersion' => 'runtimeVersion', 'sourceCommit' => 'sourceCommit'];
    }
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
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

        return $this;
    }
    /**
     * @return list<PublishAssetRequest>|null
     */
    public function getAssets(): ?array
    {
        return $this->assets ?? null;
    }
    /**
     * @param list<PublishAssetRequest>|null $assets
     */
    public function setAssets(?array $assets): self
    {
        $this->assets = $assets;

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
     * @return mixed|null
     */
    public function getExpoClient()
    {
        return $this->expoClient ?? null;
    }
    /**
     * @param mixed|null $expoClient
     */
    public function setExpoClient($expoClient): self
    {
        $this->expoClient = $expoClient;

        return $this;
    }
    /**
     * @return PublishLaunchAssetRequest|null
     */
    public function getLaunchAsset(): ?\Logres\Generated\Model\PublishLaunchAssetRequest
    {
        return $this->launchAsset ?? null;
    }
    /**
     * @param PublishLaunchAssetRequest|null $launchAsset
     */
    public function setLaunchAsset(?\Logres\Generated\Model\PublishLaunchAssetRequest $launchAsset): self
    {
        $this->launchAsset = $launchAsset;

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
     * @return bool|null
     */
    public function getRequireBinary(): ?bool
    {
        return $this->requireBinary ?? null;
    }
    /**
     * @param bool|null $requireBinary
     */
    public function setRequireBinary(?bool $requireBinary): self
    {
        $this->requireBinary = $requireBinary;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRolloutPercent(): ?int
    {
        return $this->rolloutPercent ?? null;
    }
    /**
     * @param int|null $rolloutPercent
     */
    public function setRolloutPercent(?int $rolloutPercent): self
    {
        $this->rolloutPercent = $rolloutPercent;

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
     * @return string|null
     */
    public function getSourceCommit(): ?string
    {
        return $this->sourceCommit ?? null;
    }
    /**
     * @param string|null $sourceCommit
     */
    public function setSourceCommit(?string $sourceCommit): self
    {
        $this->sourceCommit = $sourceCommit;

        return $this;
    }
}