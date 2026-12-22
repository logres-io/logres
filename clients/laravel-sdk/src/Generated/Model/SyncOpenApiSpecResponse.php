<?php

namespace Logres\Generated\Model;

class SyncOpenApiSpecResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var string|null
     */
    public ?string $archivedPriorVersion;
    /**
     * @var bool|null
     */
    public ?bool $hasBreaking;
    /**
     * @var string|null
     */
    public ?string $specId;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var bool|null
     */
    public ?bool $unchanged;
    /**
     * @var string|null
     */
    public ?string $version;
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
    public function getArchivedPriorVersion(): ?string
    {
        return $this->archivedPriorVersion ?? null;
    }
    /**
     * @param string|null $archivedPriorVersion
     */
    public function setArchivedPriorVersion(?string $archivedPriorVersion): self
    {
        $this->archivedPriorVersion = $archivedPriorVersion;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHasBreaking(): ?bool
    {
        return $this->hasBreaking ?? null;
    }
    /**
     * @param bool|null $hasBreaking
     */
    public function setHasBreaking(?bool $hasBreaking): self
    {
        $this->hasBreaking = $hasBreaking;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSpecId(): ?string
    {
        return $this->specId ?? null;
    }
    /**
     * @param string|null $specId
     */
    public function setSpecId(?string $specId): self
    {
        $this->specId = $specId;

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
     * @return bool|null
     */
    public function getUnchanged(): ?bool
    {
        return $this->unchanged ?? null;
    }
    /**
     * @param bool|null $unchanged
     */
    public function setUnchanged(?bool $unchanged): self
    {
        $this->unchanged = $unchanged;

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