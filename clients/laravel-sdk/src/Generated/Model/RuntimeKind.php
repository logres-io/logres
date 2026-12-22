<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class RuntimeKind implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $kind;
    /**
     * @var string|null
     */
    public ?string $requiredPermission;
    /**
     * @var mixed|null
     */
    public $settings;
    public function definedProperties(): array
    {
        return ['description' => 'description', 'kind' => 'kind', 'requiredPermission' => 'requiredPermission', 'settings' => 'settings'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
}