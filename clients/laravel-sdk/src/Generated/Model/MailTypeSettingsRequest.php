<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class MailTypeSettingsRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Skips the per-recipient cap and the limits (and nothing else)
     *
     * @var bool|null
     */
    public ?bool $essential;
    /**
     * 0 to 86400; null returns to the declared window; 0 turns repeat protection off
     *
     * @var int|null
     */
    public ?int $repeatWindowSeconds;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'essential' => 'essential', 'repeatWindowSeconds' => 'repeatWindowSeconds'];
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
     * @return bool|null
     */
    public function getEssential(): ?bool
    {
        return $this->essential ?? null;
    }
    /**
     * @param bool|null $essential
     */
    public function setEssential(?bool $essential): self
    {
        $this->essential = $essential;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRepeatWindowSeconds(): ?int
    {
        return $this->repeatWindowSeconds ?? null;
    }
    /**
     * @param int|null $repeatWindowSeconds
     */
    public function setRepeatWindowSeconds(?int $repeatWindowSeconds): self
    {
        $this->repeatWindowSeconds = $repeatWindowSeconds;

        return $this;
    }
}