<?php

namespace Logres\Generated\Model;

class IngestionSourceKindResponse
{
    /**
     * @var bool|null
     */
    public ?bool $builtIn;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $kind;
    /**
     * Creating or changing an ingestion of this kind needs this permission
     *
     * @var string|null
     */
    public ?string $requiredPermission;
    /**
     * The kind's settings, as the runtime describes them for the form
     *
     * @var mixed|null
     */
    public $settings;
    /**
     * @var bool|null
     */
    public ?bool $singleOwner;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return bool|null
     */
    public function getBuiltIn(): ?bool
    {
        return $this->builtIn ?? null;
    }
    /**
     * @param bool|null $builtIn
     */
    public function setBuiltIn(?bool $builtIn): self
    {
        $this->builtIn = $builtIn;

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
    public function getKind(): ?string
    {
        return $this->kind ?? null;
    }
    /**
     * @param string|null $kind
     */
    public function setKind(?string $kind): self
    {
        $this->kind = $kind;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRequiredPermission(): ?string
    {
        return $this->requiredPermission ?? null;
    }
    /**
     * @param string|null $requiredPermission
     */
    public function setRequiredPermission(?string $requiredPermission): self
    {
        $this->requiredPermission = $requiredPermission;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getSettings()
    {
        return $this->settings ?? null;
    }
    /**
     * @param mixed|null $settings
     */
    public function setSettings($settings): self
    {
        $this->settings = $settings;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSingleOwner(): ?bool
    {
        return $this->singleOwner ?? null;
    }
    /**
     * @param bool|null $singleOwner
     */
    public function setSingleOwner(?bool $singleOwner): self
    {
        $this->singleOwner = $singleOwner;

        return $this;
    }
}