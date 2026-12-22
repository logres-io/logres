<?php

namespace Logres\Generated\Model;

class PushSettingsResponse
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
     * @var PushSettingsResponseEffectiveStruct|null
     */
    public ?PushSettingsResponseEffectiveStruct $effective;
    /**
     * @var PushSettings|null
     */
    public ?PushSettings $settings;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var string|null
     */
    public ?string $updatedBy;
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
     * @return PushSettingsResponseEffectiveStruct|null
     */
    public function getEffective(): ?\Logres\Generated\Model\PushSettingsResponseEffectiveStruct
    {
        return $this->effective ?? null;
    }
    /**
     * @param PushSettingsResponseEffectiveStruct|null $effective
     */
    public function setEffective(?\Logres\Generated\Model\PushSettingsResponseEffectiveStruct $effective): self
    {
        $this->effective = $effective;

        return $this;
    }
    /**
     * @return PushSettings|null
     */
    public function getSettings(): ?\Logres\Generated\Model\PushSettings
    {
        return $this->settings ?? null;
    }
    /**
     * @param PushSettings|null $settings
     */
    public function setSettings(?\Logres\Generated\Model\PushSettings $settings): self
    {
        $this->settings = $settings;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt ?? null;
    }
    /**
     * @param \DateTime|null $updatedAt
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUpdatedBy(): ?string
    {
        return $this->updatedBy ?? null;
    }
    /**
     * @param string|null $updatedBy
     */
    public function setUpdatedBy(?string $updatedBy): self
    {
        $this->updatedBy = $updatedBy;

        return $this;
    }
}