<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdatePrincipalRequest implements AdditionalPropertiesInterface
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
    public ?bool $active;
    /**
     * Optional; asserted against the stored email — a different value is rejected, not treated as a rename
     *
     * @var string|null
     */
    public ?string $email;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * A user several people sign in as. Every SSO sign-in to it asks the identity provider for fresh credentials (prompt=login). Absent leaves it unchanged.
     *
     * @var bool|null
     */
    public ?bool $sharedAccount;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'active' => 'active', 'email' => 'email', 'name' => 'name', 'sharedAccount' => 'sharedAccount'];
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
    public function getActive(): ?bool
    {
        return $this->active ?? null;
    }
    /**
     * @param bool|null $active
     */
    public function setActive(?bool $active): self
    {
        $this->active = $active;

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
     * @return bool|null
     */
    public function getSharedAccount(): ?bool
    {
        return $this->sharedAccount ?? null;
    }
    /**
     * @param bool|null $sharedAccount
     */
    public function setSharedAccount(?bool $sharedAccount): self
    {
        $this->sharedAccount = $sharedAccount;

        return $this;
    }
}