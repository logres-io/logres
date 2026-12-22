<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateFieldWorkerRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Changing it needs the impersonate permission; clearing it ends the sessions the worker holds as an actor
     *
     * @var bool|null
     */
    public ?bool $canImpersonate;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * @var bool|null
     */
    public ?bool $isTest;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * Omit to leave unchanged; an empty string clears it
     *
     * @var string|null
     */
    public ?string $phone;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'canImpersonate' => 'canImpersonate', 'email' => 'email', 'isTest' => 'isTest', 'name' => 'name', 'phone' => 'phone'];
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
    public function getCanImpersonate(): ?bool
    {
        return $this->canImpersonate ?? null;
    }
    /**
     * @param bool|null $canImpersonate
     */
    public function setCanImpersonate(?bool $canImpersonate): self
    {
        $this->canImpersonate = $canImpersonate;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email ?? null;
    }
    /**
     * @param string|null $email
     */
    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getIsTest(): ?bool
    {
        return $this->isTest ?? null;
    }
    /**
     * @param bool|null $isTest
     */
    public function setIsTest(?bool $isTest): self
    {
        $this->isTest = $isTest;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPhone(): ?string
    {
        return $this->phone ?? null;
    }
    /**
     * @param string|null $phone
     */
    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }
}