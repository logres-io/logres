<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class ResetPasswordRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var bool|null
     */
    public ?bool $enforcePasswordComplexity;
    /**
     * @var bool|null
     */
    public ?bool $generatePassword;
    /**
     * @var string|null
     */
    public ?string $newPassword;
    /**
     * @var bool|null
     */
    public ?bool $requirePasswordChange;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'enforcePasswordComplexity' => 'enforcePasswordComplexity', 'generatePassword' => 'generatePassword', 'newPassword' => 'newPassword', 'requirePasswordChange' => 'requirePasswordChange'];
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
    public function getEnforcePasswordComplexity(): ?bool
    {
        return $this->enforcePasswordComplexity ?? null;
    }
    /**
     * @param bool|null $enforcePasswordComplexity
     */
    public function setEnforcePasswordComplexity(?bool $enforcePasswordComplexity): self
    {
        $this->enforcePasswordComplexity = $enforcePasswordComplexity;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getGeneratePassword(): ?bool
    {
        return $this->generatePassword ?? null;
    }
    /**
     * @param bool|null $generatePassword
     */
    public function setGeneratePassword(?bool $generatePassword): self
    {
        $this->generatePassword = $generatePassword;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getNewPassword(): ?string
    {
        return $this->newPassword ?? null;
    }
    /**
     * @param string|null $newPassword
     */
    public function setNewPassword(?string $newPassword): self
    {
        $this->newPassword = $newPassword;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRequirePasswordChange(): ?bool
    {
        return $this->requirePasswordChange ?? null;
    }
    /**
     * @param bool|null $requirePasswordChange
     */
    public function setRequirePasswordChange(?bool $requirePasswordChange): self
    {
        $this->requirePasswordChange = $requirePasswordChange;

        return $this;
    }
}