<?php

namespace Logres\Generated\Model;

class RunnerCapabilities
{
    /**
     * @var iterable<string, mixed>|null
     */
    public ?iterable $extra;
    /**
     * @var int|null
     */
    public ?int $protocol;
    /**
     * @var string|null
     */
    public ?string $runnerKind;
    /**
     * @var list<string>|null
     */
    public ?array $runtimes;
    /**
     * @var string|null
     */
    public ?string $version;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return iterable<string, mixed>|null
     */
    public function getExtra(): ?iterable
    {
        return $this->extra ?? null;
    }
    /**
     * @param iterable<string, mixed>|null $extra
     */
    public function setExtra(?iterable $extra): self
    {
        $this->extra = $extra;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getProtocol(): ?int
    {
        return $this->protocol ?? null;
    }
    /**
     * @param int|null $protocol
     */
    public function setProtocol(?int $protocol): self
    {
        $this->protocol = $protocol;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRunnerKind(): ?string
    {
        return $this->runnerKind ?? null;
    }
    /**
     * @param string|null $runnerKind
     */
    public function setRunnerKind(?string $runnerKind): self
    {
        $this->runnerKind = $runnerKind;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getRuntimes(): ?array
    {
        return $this->runtimes ?? null;
    }
    /**
     * @param list<string>|null $runtimes
     */
    public function setRuntimes(?array $runtimes): self
    {
        $this->runtimes = $runtimes;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getVersion(): ?string
    {
        return $this->version ?? null;
    }
    /**
     * @param string|null $version
     */
    public function setVersion(?string $version): self
    {
        $this->version = $version;

        return $this;
    }
}