<?php

namespace Logres\Generated\Model;

class SyncScheduledJobInputRequest
{
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var bool|null
     */
    public ?bool $concurrent;
    /**
     * @var list<string>|null
     */
    public ?array $crons;
    /**
     * Default 3 when omitted
     *
     * @var int|null
     */
    public ?int $deliveryMaxAttempts;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var mixed|null
     */
    public $payload;
    /**
     * @var string|null
     */
    public ?string $targetUrl;
    /**
     * @var int|null
     */
    public ?int $timeoutSeconds;
    /**
     * IANA timezone (default UTC)
     *
     * @var string|null
     */
    public ?string $timezone;
    /**
     * @var bool|null
     */
    public ?bool $tracksCompletion;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getConcurrent(): ?bool
    {
        return $this->concurrent ?? null;
    }
    /**
     * @param bool|null $concurrent
     */
    public function setConcurrent(?bool $concurrent): self
    {
        $this->concurrent = $concurrent;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getCrons(): ?array
    {
        return $this->crons ?? null;
    }
    /**
     * @param list<string>|null $crons
     */
    public function setCrons(?array $crons): self
    {
        $this->crons = $crons;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getDeliveryMaxAttempts(): ?int
    {
        return $this->deliveryMaxAttempts ?? null;
    }
    /**
     * @param int|null $deliveryMaxAttempts
     */
    public function setDeliveryMaxAttempts(?int $deliveryMaxAttempts): self
    {
        $this->deliveryMaxAttempts = $deliveryMaxAttempts;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getPayload()
    {
        return $this->payload ?? null;
    }
    /**
     * @param mixed|null $payload
     */
    public function setPayload($payload): self
    {
        $this->payload = $payload;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTargetUrl(): ?string
    {
        return $this->targetUrl ?? null;
    }
    /**
     * @param string|null $targetUrl
     */
    public function setTargetUrl(?string $targetUrl): self
    {
        $this->targetUrl = $targetUrl;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getTimeoutSeconds(): ?int
    {
        return $this->timeoutSeconds ?? null;
    }
    /**
     * @param int|null $timeoutSeconds
     */
    public function setTimeoutSeconds(?int $timeoutSeconds): self
    {
        $this->timeoutSeconds = $timeoutSeconds;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTimezone(): ?string
    {
        return $this->timezone ?? null;
    }
    /**
     * @param string|null $timezone
     */
    public function setTimezone(?string $timezone): self
    {
        $this->timezone = $timezone;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getTracksCompletion(): ?bool
    {
        return $this->tracksCompletion ?? null;
    }
    /**
     * @param bool|null $tracksCompletion
     */
    public function setTracksCompletion(?bool $tracksCompletion): self
    {
        $this->tracksCompletion = $tracksCompletion;

        return $this;
    }
}