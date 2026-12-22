<?php

namespace Logres\Generated\Model;

class CheckEmailDomainResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<string>|null
     */
    public ?array $allowedClientIds;
    /**
     * @var string|null
     */
    public ?string $authMethod;
    /**
     * @var string|null
     */
    public ?string $authProvider;
    /**
     * @var string|null
     */
    public ?string $derivedScope;
    /**
     * @var string|null
     */
    public ?string $domain;
    /**
     * @var bool|null
     */
    public ?bool $emailExists;
    /**
     * @var bool|null
     */
    public ?bool $hasIdpConfig;
    /**
     * @var string|null
     */
    public ?string $idpIssuer;
    /**
     * @var string|null
     */
    public ?string $info;
    /**
     * @var bool|null
     */
    public ?bool $isAnchorDomain;
    /**
     * @var string|null
     */
    public ?string $loginUrl;
    /**
     * @var bool|null
     */
    public ?bool $requiresClientId;
    /**
     * @var string|null
     */
    public ?string $warning;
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
     * @return list<string>|null
     */
    public function getAllowedClientIds(): ?array
    {
        return $this->allowedClientIds ?? null;
    }
    /**
     * @param list<string>|null $allowedClientIds
     */
    public function setAllowedClientIds(?array $allowedClientIds): self
    {
        $this->allowedClientIds = $allowedClientIds;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAuthMethod(): ?string
    {
        return $this->authMethod ?? null;
    }
    /**
     * @param string|null $authMethod
     */
    public function setAuthMethod(?string $authMethod): self
    {
        $this->authMethod = $authMethod;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAuthProvider(): ?string
    {
        return $this->authProvider ?? null;
    }
    /**
     * @param string|null $authProvider
     */
    public function setAuthProvider(?string $authProvider): self
    {
        $this->authProvider = $authProvider;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDerivedScope(): ?string
    {
        return $this->derivedScope ?? null;
    }
    /**
     * @param string|null $derivedScope
     */
    public function setDerivedScope(?string $derivedScope): self
    {
        $this->derivedScope = $derivedScope;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain ?? null;
    }
    /**
     * @param string|null $domain
     */
    public function setDomain(?string $domain): self
    {
        $this->domain = $domain;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getEmailExists(): ?bool
    {
        return $this->emailExists ?? null;
    }
    /**
     * @param bool|null $emailExists
     */
    public function setEmailExists(?bool $emailExists): self
    {
        $this->emailExists = $emailExists;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHasIdpConfig(): ?bool
    {
        return $this->hasIdpConfig ?? null;
    }
    /**
     * @param bool|null $hasIdpConfig
     */
    public function setHasIdpConfig(?bool $hasIdpConfig): self
    {
        $this->hasIdpConfig = $hasIdpConfig;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIdpIssuer(): ?string
    {
        return $this->idpIssuer ?? null;
    }
    /**
     * @param string|null $idpIssuer
     */
    public function setIdpIssuer(?string $idpIssuer): self
    {
        $this->idpIssuer = $idpIssuer;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getInfo(): ?string
    {
        return $this->info ?? null;
    }
    /**
     * @param string|null $info
     */
    public function setInfo(?string $info): self
    {
        $this->info = $info;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getIsAnchorDomain(): ?bool
    {
        return $this->isAnchorDomain ?? null;
    }
    /**
     * @param bool|null $isAnchorDomain
     */
    public function setIsAnchorDomain(?bool $isAnchorDomain): self
    {
        $this->isAnchorDomain = $isAnchorDomain;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLoginUrl(): ?string
    {
        return $this->loginUrl ?? null;
    }
    /**
     * @param string|null $loginUrl
     */
    public function setLoginUrl(?string $loginUrl): self
    {
        $this->loginUrl = $loginUrl;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRequiresClientId(): ?bool
    {
        return $this->requiresClientId ?? null;
    }
    /**
     * @param bool|null $requiresClientId
     */
    public function setRequiresClientId(?bool $requiresClientId): self
    {
        $this->requiresClientId = $requiresClientId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getWarning(): ?string
    {
        return $this->warning ?? null;
    }
    /**
     * @param string|null $warning
     */
    public function setWarning(?string $warning): self
    {
        $this->warning = $warning;

        return $this;
    }
}