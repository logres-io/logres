<?php

namespace Logres\Generated\Model;

class RegenerateAuthTokenResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $authToken;
    /**
     * @var string|null
     */
    public ?string $id;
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
    public function getAuthToken(): ?string
    {
        return $this->authToken ?? null;
    }
    /**
     * @param string|null $authToken
     */
    public function setAuthToken(?string $authToken): self
    {
        $this->authToken = $authToken;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }
}