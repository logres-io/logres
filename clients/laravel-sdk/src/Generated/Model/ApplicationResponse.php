<?php

namespace Logres\Generated\Model;

class ApplicationResponse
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
    public ?string $code;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $createdAt;
    /**
     * @var string|null
     */
    public ?string $defaultBaseUrl;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var bool|null
     */
    public ?bool $hasLoginClient;
    /**
     * @var string|null
     */
    public ?string $iconUrl;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $logo;
    /**
     * @var string|null
     */
    public ?string $logoMimeType;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $serviceAccountId;
    /**
     * @var string|null
     */
    public ?string $type;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * @var string|null
     */
    public ?string $website;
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
     * @return string|null
     */
    public function getDefaultBaseUrl(): ?string
    {
        return $this->defaultBaseUrl ?? null;
    }
    /**
     * @param string|null $defaultBaseUrl
     */
    public function setDefaultBaseUrl(?string $defaultBaseUrl): self
    {
        $this->defaultBaseUrl = $defaultBaseUrl;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHasLoginClient(): ?bool
    {
        return $this->hasLoginClient ?? null;
    }
    /**
     * @param bool|null $hasLoginClient
     */
    public function setHasLoginClient(?bool $hasLoginClient): self
    {
        $this->hasLoginClient = $hasLoginClient;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIconUrl(): ?string
    {
        return $this->iconUrl ?? null;
    }
    /**
     * @param string|null $iconUrl
     */
    public function setIconUrl(?string $iconUrl): self
    {
        $this->iconUrl = $iconUrl;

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
    public function getLogo(): ?string
    {
        return $this->logo ?? null;
    }
    /**
     * @param string|null $logo
     */
    public function setLogo(?string $logo): self
    {
        $this->logo = $logo;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLogoMimeType(): ?string
    {
        return $this->logoMimeType ?? null;
    }
    /**
     * @param string|null $logoMimeType
     */
    public function setLogoMimeType(?string $logoMimeType): self
    {
        $this->logoMimeType = $logoMimeType;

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
    /**
     * @return string|null
     */
    public function getWebsite(): ?string
    {
        return $this->website ?? null;
    }
    /**
     * @param string|null $website
     */
    public function setWebsite(?string $website): self
    {
        $this->website = $website;

        return $this;
    }
}