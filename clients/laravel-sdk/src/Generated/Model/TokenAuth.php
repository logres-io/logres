<?php

namespace Logres\Generated\Model;

class TokenAuth
{
    /**
     * @var string|null
     */
    public ?string $audience;
    /**
     * @var string|null
     */
    public ?string $issuer;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAudience(): ?string
    {
        return $this->audience ?? null;
    }
    /**
     * @param string|null $audience
     */
    public function setAudience(?string $audience): self
    {
        $this->audience = $audience;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIssuer(): ?string
    {
        return $this->issuer ?? null;
    }
    /**
     * @param string|null $issuer
     */
    public function setIssuer(?string $issuer): self
    {
        $this->issuer = $issuer;

        return $this;
    }
}