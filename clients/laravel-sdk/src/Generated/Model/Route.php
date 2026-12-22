<?php

namespace Logres\Generated\Model;

class Route
{
    /**
     * @var string|null
     */
    public ?string $address;
    /**
     * @var string|null
     */
    public ?string $alias;
    /**
     * @var list<string>|null
     */
    public ?array $aliasPrefixes;
    /**
     * @var string|null
     */
    public ?string $hostname;
    /**
     * @var string|null
     */
    public ?string $pathPrefix;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAddress(): ?string
    {
        return $this->address ?? null;
    }
    /**
     * @param string|null $address
     */
    public function setAddress(?string $address): self
    {
        $this->address = $address;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAlias(): ?string
    {
        return $this->alias ?? null;
    }
    /**
     * @param string|null $alias
     */
    public function setAlias(?string $alias): self
    {
        $this->alias = $alias;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getAliasPrefixes(): ?array
    {
        return $this->aliasPrefixes ?? null;
    }
    /**
     * @param list<string>|null $aliasPrefixes
     */
    public function setAliasPrefixes(?array $aliasPrefixes): self
    {
        $this->aliasPrefixes = $aliasPrefixes;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getHostname(): ?string
    {
        return $this->hostname ?? null;
    }
    /**
     * @param string|null $hostname
     */
    public function setHostname(?string $hostname): self
    {
        $this->hostname = $hostname;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPathPrefix(): ?string
    {
        return $this->pathPrefix ?? null;
    }
    /**
     * @param string|null $pathPrefix
     */
    public function setPathPrefix(?string $pathPrefix): self
    {
        $this->pathPrefix = $pathPrefix;

        return $this;
    }
}