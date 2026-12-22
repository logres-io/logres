<?php

namespace Logres\Generated\Model;

class RegisterCompleteResponse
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
    public ?string $credentialId;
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
    public function getCredentialId(): ?string
    {
        return $this->credentialId ?? null;
    }
    /**
     * @param string|null $credentialId
     */
    public function setCredentialId(?string $credentialId): self
    {
        $this->credentialId = $credentialId;

        return $this;
    }
}