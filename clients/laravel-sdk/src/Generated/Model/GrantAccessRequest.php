<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class GrantAccessRequest implements AdditionalPropertiesInterface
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
    public ?bool $canWrite;
    /**
     * @var string|null
     */
    public ?string $roleCode;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'canWrite' => 'canWrite', 'roleCode' => 'roleCode'];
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
    public function getCanWrite(): ?bool
    {
        return $this->canWrite ?? null;
    }
    /**
     * @param bool|null $canWrite
     */
    public function setCanWrite(?bool $canWrite): self
    {
        $this->canWrite = $canWrite;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRoleCode(): ?string
    {
        return $this->roleCode ?? null;
    }
    /**
     * @param string|null $roleCode
     */
    public function setRoleCode(?string $roleCode): self
    {
        $this->roleCode = $roleCode;

        return $this;
    }
}