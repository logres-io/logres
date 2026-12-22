<?php

namespace Logres\Generated\Model;

class PrincipalResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var bool|null
     */
    public ?bool $active;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $developerCredentialUpdatedAt;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * @var string|null
     */
    public ?string $generatedPassword;
    /**
     * @var list<string>|null
     */
    public ?array $grantedClientIds;
    /**
     * @var bool|null
     */
    public ?bool $hasDeveloperCredential;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $idpType;
    /**
     * @var string|null
     */
    public ?string $inviteLink;
    /**
     * @var bool|null
     */
    public ?bool $isAnchorUser;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var bool|null
     */
    public ?bool $passwordChangeRequired;
    /**
     * @var list<string>|null
     */
    public ?array $roles;
    /**
     * @var string|null
     */
    public ?string $scope;
    /**
     * @var string|null
     */
    public ?string $serviceAccountId;
    /**
     * @var bool|null
     */
    public ?bool $sharedAccount;
    /**
     * @var bool|null
     */
    public ?bool $synthetic;
    /**
     * @var list<string>|null
     */
    public ?array $twoFactorMethods;
    /**
     * @var string|null
     */
    public ?string $type;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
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
     * @return bool|null
     */
    public function getActive(): ?bool
    {
        return $this->active ?? null;
    }
    /**
     * @param bool|null $active
     */
    public function setActive(?bool $active): self
    {
        $this->active = $active;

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
     * @return \DateTime|null
     */
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt ?? null;
    }
    /**
     * @param \DateTime|null $createdAt
     */
    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getDeveloperCredentialUpdatedAt(): ?\DateTime
    {
        return $this->developerCredentialUpdatedAt ?? null;
    }
    /**
     * @param \DateTime|null $developerCredentialUpdatedAt
     */
    public function setDeveloperCredentialUpdatedAt(?\DateTime $developerCredentialUpdatedAt): self
    {
        $this->developerCredentialUpdatedAt = $developerCredentialUpdatedAt;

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
     * @return list<string>|null
     */
    public function getGrantedClientIds(): ?array
    {
        return $this->grantedClientIds ?? null;
    }
    /**
     * @param list<string>|null $grantedClientIds
     */
    public function setGrantedClientIds(?array $grantedClientIds): self
    {
        $this->grantedClientIds = $grantedClientIds;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHasDeveloperCredential(): ?bool
    {
        return $this->hasDeveloperCredential ?? null;
    }
    /**
     * @param bool|null $hasDeveloperCredential
     */
    public function setHasDeveloperCredential(?bool $hasDeveloperCredential): self
    {
        $this->hasDeveloperCredential = $hasDeveloperCredential;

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
    public function getIdpType(): ?string
    {
        return $this->idpType ?? null;
    }
    /**
     * @param string|null $idpType
     */
    public function setIdpType(?string $idpType): self
    {
        $this->idpType = $idpType;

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
    /**
     * @return bool|null
     */
    public function getIsAnchorUser(): ?bool
    {
        return $this->isAnchorUser ?? null;
    }
    /**
     * @param bool|null $isAnchorUser
     */
    public function setIsAnchorUser(?bool $isAnchorUser): self
    {
        $this->isAnchorUser = $isAnchorUser;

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
    public function getPasswordChangeRequired(): ?bool
    {
        return $this->passwordChangeRequired ?? null;
    }
    /**
     * @param bool|null $passwordChangeRequired
     */
    public function setPasswordChangeRequired(?bool $passwordChangeRequired): self
    {
        $this->passwordChangeRequired = $passwordChangeRequired;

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
    public function getServiceAccountId(): ?string
    {
        return $this->serviceAccountId ?? null;
    }
    /**
     * @param string|null $serviceAccountId
     */
    public function setServiceAccountId(?string $serviceAccountId): self
    {
        $this->serviceAccountId = $serviceAccountId;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSharedAccount(): ?bool
    {
        return $this->sharedAccount ?? null;
    }
    /**
     * @param bool|null $sharedAccount
     */
    public function setSharedAccount(?bool $sharedAccount): self
    {
        $this->sharedAccount = $sharedAccount;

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
    /**
     * @return list<string>|null
     */
    public function getTwoFactorMethods(): ?array
    {
        return $this->twoFactorMethods ?? null;
    }
    /**
     * @param list<string>|null $twoFactorMethods
     */
    public function setTwoFactorMethods(?array $twoFactorMethods): self
    {
        $this->twoFactorMethods = $twoFactorMethods;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type ?? null;
    }
    /**
     * @param string|null $type
     */
    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt ?? null;
    }
    /**
     * @param \DateTime|null $updatedAt
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}