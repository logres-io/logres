<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SyncDispatchPoolsRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<SyncDispatchPoolInputRequest>|null
     */
    public ?array $pools;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'pools' => 'pools'];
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
     * @return list<SyncDispatchPoolInputRequest>|null
     */
    public function getPools(): ?array
    {
        return $this->pools ?? null;
    }
    /**
     * @param list<SyncDispatchPoolInputRequest>|null $pools
     */
    public function setPools(?array $pools): self
    {
        $this->pools = $pools;

        return $this;
    }
}