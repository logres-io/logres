<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateUserRequest implements AdditionalPropertiesInterface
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
     * @var bool|null
     */
    public ?bool $enforcePasswordComplexity;
    /**
     * @var bool|null
     */
    public ?bool $generatePassword;
    /**
     * @var string|null
     */
    public ?string $inviteRedirectUri;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $password;
    /**
     * @var bool|null
     */
    public ?bool $returnInviteLink;
    /**
     * @var string|null
     */
    public ?string $scope;
    /**
     * @var bool|null
     */
    public ?bool $sendInvitation;
    /**
     * @var bool|null
     */
    public ?bool $synthetic;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'clientId' => 'clientId', 'email' => 'email', 'enforcePasswordComplexity' => 'enforcePasswordComplexity', 'generatePassword' => 'generatePassword', 'inviteRedirectUri' => 'inviteRedirectUri', 'name' => 'name', 'password' => 'password', 'returnInviteLink' => 'returnInviteLink', 'scope' => 'scope', 'sendInvitation' => 'sendInvitation', 'synthetic' => 'synthetic'];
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
     * @return bool|null
     */
    public function getEnforcePasswordComplexity(): ?bool
    {
        return $this->enforcePasswordComplexity ?? null;
    }
    /**
     * @param bool|null $enforcePasswordComplexity
     */
    public function setEnforcePasswordComplexity(?bool $enforcePasswordComplexity): self
    {
        $this->enforcePasswordComplexity = $enforcePasswordComplexity;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getGeneratePassword(): ?bool
    {
        return $this->generatePassword ?? null;
    }
    /**
     * @param bool|null $generatePassword
     */
    public function setGeneratePassword(?bool $generatePassword): self
    {
        $this->generatePassword = $generatePassword;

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
     * @return string|null
     */
    public function getPassword(): ?string
    {
        return $this->password ?? null;
    }
    /**
     * @param string|null $password
     */
    public function setPassword(?string $password): self
    {
        $this->password = $password;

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
    /**
     * @return bool|null
     */
    public function getSynthetic(): ?bool
    {
        return $this->synthetic ?? null;
    }
    /**
     * @param bool|null $synthetic
     */
    public function setSynthetic(?bool $synthetic): self
    {
        $this->synthetic = $synthetic;

        return $this;
    }
}