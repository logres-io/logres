<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class InviteApplicationUserRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * @var string|null
     */
    public ?string $inviteRedirectUri;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var bool|null
     */
    public ?bool $returnInviteLink;
    /**
     * @var list<string>|null
     */
    public ?array $roles;
    /**
     * @var bool|null
     */
    public ?bool $sendInvitation;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientId' => 'clientId', 'email' => 'email', 'inviteRedirectUri' => 'inviteRedirectUri', 'name' => 'name', 'returnInviteLink' => 'returnInviteLink', 'roles' => 'roles', 'sendInvitation' => 'sendInvitation'];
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
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email ?? null;
    }
    /**
     * @param string|null $email
     */
    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getInviteRedirectUri(): ?string
    {
        return $this->inviteRedirectUri ?? null;
    }
    /**
     * @param string|null $inviteRedirectUri
     */
    public function setInviteRedirectUri(?string $inviteRedirectUri): self
    {
        $this->inviteRedirectUri = $inviteRedirectUri;

        return $this;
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
     * @return bool|null
     */
    public function getReturnInviteLink(): ?bool
    {
        return $this->returnInviteLink ?? null;
    }
    /**
     * @param bool|null $returnInviteLink
     */
    public function setReturnInviteLink(?bool $returnInviteLink): self
    {
        $this->returnInviteLink = $returnInviteLink;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getRoles(): ?array
    {
        return $this->roles ?? null;
    }
    /**
     * @param list<string>|null $roles
     */
    public function setRoles(?array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSendInvitation(): ?bool
    {
        return $this->sendInvitation ?? null;
    }
    /**
     * @param bool|null $sendInvitation
     */
    public function setSendInvitation(?bool $sendInvitation): self
    {
        $this->sendInvitation = $sendInvitation;

        return $this;
    }
}