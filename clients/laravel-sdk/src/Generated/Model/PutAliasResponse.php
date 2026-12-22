<?php

namespace Logres\Generated\Model;

class PutAliasResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var AliasResponse|null
     */
    public ?AliasResponse $alias;
    /**
     * @var WiringResponse|null
     */
    public ?WiringResponse $wiring;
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
     * @return AliasResponse|null
     */
    public function getAlias(): ?\Logres\Generated\Model\AliasResponse
    {
        return $this->alias ?? null;
    }
    /**
     * @param AliasResponse|null $alias
     */
    public function setAlias(?\Logres\Generated\Model\AliasResponse $alias): self
    {
        $this->alias = $alias;

        return $this;
    }
    /**
     * @return WiringResponse|null
     */
    public function getWiring(): ?\Logres\Generated\Model\WiringResponse
    {
        return $this->wiring ?? null;
    }
    /**
     * @param WiringResponse|null $wiring
     */
    public function setWiring(?\Logres\Generated\Model\WiringResponse $wiring): self
    {
        $this->wiring = $wiring;

        return $this;
    }
}