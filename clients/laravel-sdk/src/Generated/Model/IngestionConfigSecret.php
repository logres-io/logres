<?php

namespace Logres\Generated\Model;

class IngestionConfigSecret
{
    /**
     * The path of the setting in the entry, such as password or auth.clientSecret
     *
     * @var string|null
     */
    public ?string $field;
    /**
     * The name of the secret the entry gives the setting; absent when it names none
     *
     * @var string|null
     */
    public ?string $name;
    /**
     * The secret has a value at this client
     *
     * @var bool|null
     */
    public ?bool $set;
    /**
     * When the value was last set, RFC 3339; absent when not set
     *
     * @var string|null
     */
    public ?string $updatedAt;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getField(): ?string
    {
        return $this->field ?? null;
    }
    /**
     * @param string|null $field
     */
    public function setField(?string $field): self
    {
        $this->field = $field;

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
    public function getSet(): ?bool
    {
        return $this->set ?? null;
    }
    /**
     * @param bool|null $set
     */
    public function setSet(?bool $set): self
    {
        $this->set = $set;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt ?? null;
    }
    /**
     * @param string|null $updatedAt
     */
    public function setUpdatedAt(?string $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}