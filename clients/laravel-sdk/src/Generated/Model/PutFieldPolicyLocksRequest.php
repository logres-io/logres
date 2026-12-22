<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class PutFieldPolicyLocksRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The members applications may not override; an existing override of one is kept and does not apply
     *
     * @var list<string>|null
     */
    public ?array $lockedMembers;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'lockedMembers' => 'lockedMembers'];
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
     * @return list<string>|null
     */
    public function getLockedMembers(): ?array
    {
        return $this->lockedMembers ?? null;
    }
    /**
     * @param list<string>|null $lockedMembers
     */
    public function setLockedMembers(?array $lockedMembers): self
    {
        $this->lockedMembers = $lockedMembers;

        return $this;
    }
}