<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class RouteState implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $error;
    /**
     * @var string|null
     */
    public ?string $ingestionId;
    /**
     * STARTED is running, FAILING is running but the source keeps failing, FAILED could not be built or started
     *
     * @var string|null
     */
    public ?string $status;
    /**
     * @var int|null
     */
    public ?int $version;
    public function definedProperties(): array
    {
        return ['error' => 'error', 'ingestionId' => 'ingestionId', 'status' => 'status', 'version' => 'version'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getError(): ?string
    {
        return $this->error ?? null;
    }
    /**
     * @param string|null $error
     */
    public function setError(?string $error): self
    {
        $this->error = $error;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIngestionId(): ?string
    {
        return $this->ingestionId ?? null;
    }
    /**
     * @param string|null $ingestionId
     */
    public function setIngestionId(?string $ingestionId): self
    {
        $this->ingestionId = $ingestionId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }
    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version ?? null;
    }
    /**
     * @param int|null $version
     */
    public function setVersion(?int $version): self
    {
        $this->version = $version;

        return $this;
    }
}