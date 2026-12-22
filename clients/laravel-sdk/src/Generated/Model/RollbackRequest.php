<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class RollbackRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $appKey;
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var string|null
     */
    public ?string $channel;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * @var string|null
     */
    public ?string $platform;
    /**
     * @var string|null
     */
    public ?string $runtimeVersion;
    /**
     * PREVIOUS republishes the update before the current one; EMBEDDED tells phones to run their embedded bundle
     *
     * @var string|null
     */
    public ?string $to;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'appKey' => 'appKey', 'applicationCode' => 'applicationCode', 'channel' => 'channel', 'message' => 'message', 'platform' => 'platform', 'runtimeVersion' => 'runtimeVersion', 'to' => 'to'];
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
    public function getTo(): ?string
    {
        return $this->to ?? null;
    }
    /**
     * @param string|null $to
     */
    public function setTo(?string $to): self
    {
        $this->to = $to;

        return $this;
    }
}