<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateIdpRoleMappingRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $idpRoleName;
    /**
     * @var string|null
     */
    public ?string $idpType;
    /**
     * @var string|null
     */
    public ?string $platformRoleName;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'idpRoleName' => 'idpRoleName', 'idpType' => 'idpType', 'platformRoleName' => 'platformRoleName'];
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
     * @return string|null
     */
    public function getIdpRoleName(): ?string
    {
        return $this->idpRoleName ?? null;
    }
    /**
     * @param string|null $idpRoleName
     */
    public function setIdpRoleName(?string $idpRoleName): self
    {
        $this->idpRoleName = $idpRoleName;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIdpType(): ?string
    {
        return $this->idpType ?? null;
    }
    /**
     * @param string|null $idpType
     */
    public function setIdpType(?string $idpType): self
    {
        $this->idpType = $idpType;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPlatformRoleName(): ?string
    {
        return $this->platformRoleName ?? null;
    }
    /**
     * @param string|null $platformRoleName
     */
    public function setPlatformRoleName(?string $platformRoleName): self
    {
        $this->platformRoleName = $platformRoleName;

        return $this;
    }
}