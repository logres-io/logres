<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdatePrincipalRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    protected $dollarSchema;
    /**
     * @var bool|null
     */
    protected $active;
    /**
     * Optional; asserted against the stored email — a different value is rejected, not treated as a rename
     *
     * @var string|null
     */
    protected $email;
    /**
     * @var string|null
     */
    protected $name;
    /**
     * A user several people sign in as. Every SSO sign-in to it asks the identity provider for fresh credentials (prompt=login). Absent leaves it unchanged.
     *
     * @var bool|null
     */
    protected $sharedAccount;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @return string|null
     */
    public function getDollarSchema(): ?string
    {
        return $this->dollarSchema;
    }
    /**
     * A URL to the JSON Schema for this object.
     *
     * @param string|null $dollarSchema
     *
     * @return self
     */
    public function setDollarSchema(?string $dollarSchema): self
    {
        $this->initialized['dollarSchema'] = true;
        $this->dollarSchema = $dollarSchema;
        return $this;
    }
    /**
     * @return bool|null
     */
    public function getActive(): ?bool
    {
        return $this->active;
    }
    /**
     * @param bool|null $active
     *
     * @return self
     */
    public function setActive(?bool $active): self
    {
        $this->initialized['active'] = true;
        $this->active = $active;
        return $this;
    }
    /**
     * Optional; asserted against the stored email — a different value is rejected, not treated as a rename
     *
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }
    /**
     * Optional; asserted against the stored email — a different value is rejected, not treated as a rename
     *
     * @param string|null $email
     *
     * @return self
     */
    public function setEmail(?string $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * A user several people sign in as. Every SSO sign-in to it asks the identity provider for fresh credentials (prompt=login). Absent leaves it unchanged.
     *
     * @return bool|null
     */
    public function getSharedAccount(): ?bool
    {
        return $this->sharedAccount;
    }
    /**
     * A user several people sign in as. Every SSO sign-in to it asks the identity provider for fresh credentials (prompt=login). Absent leaves it unchanged.
     *
     * @param bool|null $sharedAccount
     *
     * @return self
     */
    public function setSharedAccount(?bool $sharedAccount): self
    {
        $this->initialized['sharedAccount'] = true;
        $this->sharedAccount = $sharedAccount;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['dollarSchema' => ['$schema', 'getDollarSchema', 'setDollarSchema'], 'active' => ['active', 'getActive', 'setActive'], 'email' => ['email', 'getEmail', 'setEmail'], 'name' => ['name', 'getName', 'setName'], 'sharedAccount' => ['sharedAccount', 'getSharedAccount', 'setSharedAccount']];
    }
}