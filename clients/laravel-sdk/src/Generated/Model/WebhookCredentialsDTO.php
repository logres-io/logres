<?php

namespace Logres\Generated\Model;

class WebhookCredentialsDTO
{
    /**
     * @var string|null
     */
    public ?string $authType;
    /**
     * @var string|null
     */
    public ?string $headerName;
    /**
     * @var string|null
     */
    public ?string $password;
    /**
     * @var string|null
     */
    public ?string $signatureHeader;
    /**
     * @var string|null
     */
    public ?string $signingAlgorithm;
    /**
     * @var string|null
     */
    public ?string $signingSecret;
    /**
     * @var string|null
     */
    public ?string $token;
    /**
     * @var string|null
     */
    public ?string $username;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAuthType(): ?string
    {
        return $this->authType ?? null;
    }
    /**
     * @param string|null $authType
     */
    public function setAuthType(?string $authType): self
    {
        $this->authType = $authType;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getHeaderName(): ?string
    {
        return $this->headerName ?? null;
    }
    /**
     * @param string|null $headerName
     */
    public function setHeaderName(?string $headerName): self
    {
        $this->headerName = $headerName;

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
     * @return string|null
     */
    public function getSignatureHeader(): ?string
    {
        return $this->signatureHeader ?? null;
    }
    /**
     * @param string|null $signatureHeader
     */
    public function setSignatureHeader(?string $signatureHeader): self
    {
        $this->signatureHeader = $signatureHeader;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSigningAlgorithm(): ?string
    {
        return $this->signingAlgorithm ?? null;
    }
    /**
     * @param string|null $signingAlgorithm
     */
    public function setSigningAlgorithm(?string $signingAlgorithm): self
    {
        $this->signingAlgorithm = $signingAlgorithm;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSigningSecret(): ?string
    {
        return $this->signingSecret ?? null;
    }
    /**
     * @param string|null $signingSecret
     */
    public function setSigningSecret(?string $signingSecret): self
    {
        $this->signingSecret = $signingSecret;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getToken(): ?string
    {
        return $this->token ?? null;
    }
    /**
     * @param string|null $token
     */
    public function setToken(?string $token): self
    {
        $this->token = $token;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUsername(): ?string
    {
        return $this->username ?? null;
    }
    /**
     * @param string|null $username
     */
    public function setUsername(?string $username): self
    {
        $this->username = $username;

        return $this;
    }
}