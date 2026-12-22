<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class PublishBinaryRequest implements AdditionalPropertiesInterface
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
     * The channel; when the binary names its expo-channel-name it must be this
     *
     * @var string|null
     */
    public ?string $channel;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * Only android: an iOS app cannot be installed from a link
     *
     * @var string|null
     */
    public ?string $platform;
    /**
     * Lower-case hex SHA-256 of the uploaded file
     *
     * @var string|null
     */
    public ?string $sha256;
    /**
     * @var string|null
     */
    public ?string $sourceCommit;
    /**
     * release (the build real users get: not debuggable, not signed with a debug keystore), debug, or another name
     *
     * @var string|null
     */
    public ?string $variant;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'appKey' => 'appKey', 'applicationCode' => 'applicationCode', 'channel' => 'channel', 'message' => 'message', 'platform' => 'platform', 'sha256' => 'sha256', 'sourceCommit' => 'sourceCommit', 'variant' => 'variant'];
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
    /**
     * @return string|null
     */
    public function getVariant(): ?string
    {
        return $this->variant ?? null;
    }
    /**
     * @param string|null $variant
     */
    public function setVariant(?string $variant): self
    {
        $this->variant = $variant;

        return $this;
    }
}