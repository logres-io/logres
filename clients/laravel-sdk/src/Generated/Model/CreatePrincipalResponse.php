<?php

namespace Logres\Generated\Model;

class CreatePrincipalResponse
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
    public ?string $generatedPassword;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $inviteLink;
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
    public function getGeneratedPassword(): ?string
    {
        return $this->generatedPassword ?? null;
    }
    /**
     * @param string|null $generatedPassword
     */
    public function setGeneratedPassword(?string $generatedPassword): self
    {
        $this->generatedPassword = $generatedPassword;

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
    /**
     * @return string|null
     */
    public function getInviteLink(): ?string
    {
        return $this->inviteLink ?? null;
    }
    /**
     * @param string|null $inviteLink
     */
    public function setInviteLink(?string $inviteLink): self
    {
        $this->inviteLink = $inviteLink;

        return $this;
    }
}