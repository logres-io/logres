<?php

namespace Logres\Generated\Model;

class ServiceAccountTokenResponse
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
    public ?string $accessToken;
    /**
     * @var int|null
     */
    public ?int $expiresIn;
    /**
     * @var string|null
     */
    public ?string $scope;
    /**
     * @var string|null
     */
    public ?string $tokenType;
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
    public function getAccessToken(): ?string
    {
        return $this->accessToken ?? null;
    }
    /**
     * @param string|null $accessToken
     */
    public function setAccessToken(?string $accessToken): self
    {
        $this->accessToken = $accessToken;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getExpiresIn(): ?int
    {
        return $this->expiresIn ?? null;
    }
    /**
     * @param int|null $expiresIn
     */
    public function setExpiresIn(?int $expiresIn): self
    {
        $this->expiresIn = $expiresIn;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getScope(): ?string
    {
        return $this->scope ?? null;
    }
    /**
     * @param string|null $scope
     */
    public function setScope(?string $scope): self
    {
        $this->scope = $scope;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTokenType(): ?string
    {
        return $this->tokenType ?? null;
    }
    /**
     * @param string|null $tokenType
     */
    public function setTokenType(?string $tokenType): self
    {
        $this->tokenType = $tokenType;

        return $this;
    }
}