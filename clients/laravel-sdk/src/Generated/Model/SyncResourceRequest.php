<?php

namespace Logres\Generated\Model;

class SyncResourceRequest
{
    /**
     * 1 to 100 characters, shown on the page where a person approves an agent
     *
     * @var string|null
     */
    public ?string $name;
    /**
     * The resource's URI, such as the application's MCP endpoint: https (http only on a loopback host), no query, no fragment. Stored and compared in canonical form (lower-case scheme and host, no default port)
     *
     * @var string|null
     */
    public ?string $uri;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
    public function getUri(): ?string
    {
        return $this->uri ?? null;
    }
    /**
     * @param string|null $uri
     */
    public function setUri(?string $uri): self
    {
        $this->uri = $uri;

        return $this;
    }
}