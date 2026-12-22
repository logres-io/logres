<?php

namespace Logres\Generated\Model;

class PublicationResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Whether this platform is configured to publish credentials at all
     *
     * @var bool|null
     */
    public ?bool $available;
    /**
     * @var string|null
     */
    public ?string $basePath;
    /**
     * @var bool|null
     */
    public ?bool $enabled;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $enabledAt;
    /**
     * @var string|null
     */
    public ?string $enabledBy;
    /**
     * @var list<ItemResponse>|null
     */
    public ?array $items;
    /**
     * OAuth clients only: set when the client belongs to a service account, whose publication carries its credentials
     *
     * @var string|null
     */
    public ?string $linkedServiceAccountId;
    /**
     * @var string|null
     */
    public ?string $store;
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
    public function getAvailable(): ?bool
    {
        return $this->available ?? null;
    }
    /**
     * @param bool|null $available
     */
    public function setAvailable(?bool $available): self
    {
        $this->available = $available;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getBasePath(): ?string
    {
        return $this->basePath ?? null;
    }
    /**
     * @param string|null $basePath
     */
    public function setBasePath(?string $basePath): self
    {
        $this->basePath = $basePath;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getEnabled(): ?bool
    {
        return $this->enabled ?? null;
    }
    /**
     * @param bool|null $enabled
     */
    public function setEnabled(?bool $enabled): self
    {
        $this->enabled = $enabled;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getEnabledAt(): ?\DateTime
    {
        return $this->enabledAt ?? null;
    }
    /**
     * @param \DateTime|null $enabledAt
     */
    public function setEnabledAt(?\DateTime $enabledAt): self
    {
        $this->enabledAt = $enabledAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEnabledBy(): ?string
    {
        return $this->enabledBy ?? null;
    }
    /**
     * @param string|null $enabledBy
     */
    public function setEnabledBy(?string $enabledBy): self
    {
        $this->enabledBy = $enabledBy;

        return $this;
    }
    /**
     * @return list<ItemResponse>|null
     */
    public function getItems(): ?array
    {
        return $this->items ?? null;
    }
    /**
     * @param list<ItemResponse>|null $items
     */
    public function setItems(?array $items): self
    {
        $this->items = $items;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getLinkedServiceAccountId(): ?string
    {
        return $this->linkedServiceAccountId ?? null;
    }
    /**
     * @param string|null $linkedServiceAccountId
     */
    public function setLinkedServiceAccountId(?string $linkedServiceAccountId): self
    {
        $this->linkedServiceAccountId = $linkedServiceAccountId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStore(): ?string
    {
        return $this->store ?? null;
    }
    /**
     * @param string|null $store
     */
    public function setStore(?string $store): self
    {
        $this->store = $store;

        return $this;
    }
}