<?php

namespace Logres\Generated\Model;

class _Function
{
    /**
     * @var string|null
     */
    public ?string $address;
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var iterable<string, string>|null
     */
    public ?iterable $config;
    /**
     * @var iterable<string, string>|null
     */
    public ?iterable $db;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var Limits|null
     */
    public ?Limits $limits;
    /**
     * @var iterable<string, string>|null
     */
    public ?iterable $secrets;
    /**
     * @var list<TraceState>|null
     */
    public ?array $trace;
    /**
     * @var list<Version>|null
     */
    public ?array $versions;
    /**
     * @var bool|null
     */
    public ?bool $warm;
    /**
     * @var string|null
     */
    public ?string $webhookSecret;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAddress(): ?string
    {
        return $this->address ?? null;
    }
    /**
     * @param string|null $address
     */
    public function setAddress(?string $address): self
    {
        $this->address = $address;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationId(): ?string
    {
        return $this->applicationId ?? null;
    }
    /**
     * @param string|null $applicationId
     */
    public function setApplicationId(?string $applicationId): self
    {
        $this->applicationId = $applicationId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

        return $this;
    }
    /**
     * @return iterable<string, string>|null
     */
    public function getConfig(): ?iterable
    {
        return $this->config ?? null;
    }
    /**
     * @param iterable<string, string>|null $config
     */
    public function setConfig(?iterable $config): self
    {
        $this->config = $config;

        return $this;
    }
    /**
     * @return iterable<string, string>|null
     */
    public function getDb(): ?iterable
    {
        return $this->db ?? null;
    }
    /**
     * @param iterable<string, string>|null $db
     */
    public function setDb(?iterable $db): self
    {
        $this->db = $db;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }
    /**
     * @return Limits|null
     */
    public function getLimits(): ?\Logres\Generated\Model\Limits
    {
        return $this->limits ?? null;
    }
    /**
     * @param Limits|null $limits
     */
    public function setLimits(?\Logres\Generated\Model\Limits $limits): self
    {
        $this->limits = $limits;

        return $this;
    }
    /**
     * @return iterable<string, string>|null
     */
    public function getSecrets(): ?iterable
    {
        return $this->secrets ?? null;
    }
    /**
     * @param iterable<string, string>|null $secrets
     */
    public function setSecrets(?iterable $secrets): self
    {
        $this->secrets = $secrets;

        return $this;
    }
    /**
     * @return list<TraceState>|null
     */
    public function getTrace(): ?array
    {
        return $this->trace ?? null;
    }
    /**
     * @param list<TraceState>|null $trace
     */
    public function setTrace(?array $trace): self
    {
        $this->trace = $trace;

        return $this;
    }
    /**
     * @return list<Version>|null
     */
    public function getVersions(): ?array
    {
        return $this->versions ?? null;
    }
    /**
     * @param list<Version>|null $versions
     */
    public function setVersions(?array $versions): self
    {
        $this->versions = $versions;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getWarm(): ?bool
    {
        return $this->warm ?? null;
    }
    /**
     * @param bool|null $warm
     */
    public function setWarm(?bool $warm): self
    {
        $this->warm = $warm;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getWebhookSecret(): ?string
    {
        return $this->webhookSecret ?? null;
    }
    /**
     * @param string|null $webhookSecret
     */
    public function setWebhookSecret(?string $webhookSecret): self
    {
        $this->webhookSecret = $webhookSecret;

        return $this;
    }
}