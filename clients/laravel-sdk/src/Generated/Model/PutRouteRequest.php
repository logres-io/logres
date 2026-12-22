<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class PutRouteRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * An existing alias name to route to; omitted routes to live
     *
     * @var string|null
     */
    public ?string $alias;
    /**
     * Opt-in alias prefixes: for each prefix p, "p-<hostname>" serves alias p (live routes only; no hyphens)
     *
     * @var list<string>|null
     */
    public ?array $aliasPrefixes;
    /**
     * A lowercase DNS hostname covered by a claimed zone (no port, no wildcard)
     *
     * @var string|null
     */
    public ?string $hostname;
    /**
     * The path prefix routed to this function, e.g. "/" or "/webhooks"
     *
     * @var string|null
     */
    public ?string $pathPrefix;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'alias' => 'alias', 'aliasPrefixes' => 'aliasPrefixes', 'hostname' => 'hostname', 'pathPrefix' => 'pathPrefix'];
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