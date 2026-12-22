<?php

namespace Logres\Generated\Model;

class MailSenderResponse
{
    /**
     * @var string|null
     */
    public ?string $applicationId;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $displayName;
    /**
     * @var string|null
     */
    public ?string $domainId;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $localPart;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getApplicationId(): ?string
    {
        return $this->applicationId ?? null;
    }
    /**
     * @param string|null $applicationId
     */
    public function setApplicationId(?string $applicationId): self
    {
        $this->applicationId = $applicationId;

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
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDisplayName(): ?string
    {
        return $this->displayName ?? null;
    }
    /**
     * @param string|null $displayName
     */
    public function setDisplayName(?string $displayName): self
    {
        $this->displayName = $displayName;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDomainId(): ?string
    {
        return $this->domainId ?? null;
    }
    /**
     * @param string|null $domainId
     */
    public function setDomainId(?string $domainId): self
    {
        $this->domainId = $domainId;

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
    public function getLocalPart(): ?string
    {
        return $this->localPart ?? null;
    }
    /**
     * @param string|null $localPart
     */
    public function setLocalPart(?string $localPart): self
    {
        $this->localPart = $localPart;

        return $this;
    }
}