<?php

namespace Logres\Generated\Model;

class Desired
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var TokenAuth|null
     */
    public ?TokenAuth $auth;
    /**
     * @var list<_Function>|null
     */
    public ?array $functions;
    /**
     * @var string|null
     */
    public ?string $pool;
    /**
     * @var int|null
     */
    public ?int $revision;
    /**
     * @var list<Route>|null
     */
    public ?array $routes;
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
     * @return TokenAuth|null
     */
    public function getAuth(): ?\Logres\Generated\Model\TokenAuth
    {
        return $this->auth ?? null;
    }
    /**
     * @param TokenAuth|null $auth
     */
    public function setAuth(?\Logres\Generated\Model\TokenAuth $auth): self
    {
        $this->auth = $auth;

        return $this;
    }
    /**
     * @return list<_Function>|null
     */
    public function getFunctions(): ?array
    {
        return $this->functions ?? null;
    }
    /**
     * @param list<_Function>|null $functions
     */
    public function setFunctions(?array $functions): self
    {
        $this->functions = $functions;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPool(): ?string
    {
        return $this->pool ?? null;
    }
    /**
     * @param string|null $pool
     */
    public function setPool(?string $pool): self
    {
        $this->pool = $pool;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRevision(): ?int
    {
        return $this->revision ?? null;
    }
    /**
     * @param int|null $revision
     */
    public function setRevision(?int $revision): self
    {
        $this->revision = $revision;

        return $this;
    }
    /**
     * @return list<Route>|null
     */
    public function getRoutes(): ?array
    {
        return $this->routes ?? null;
    }
    /**
     * @param list<Route>|null $routes
     */
    public function setRoutes(?array $routes): self
    {
        $this->routes = $routes;

        return $this;
    }
}