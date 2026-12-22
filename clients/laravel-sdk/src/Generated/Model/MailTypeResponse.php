<?php

namespace Logres\Generated\Model;

class MailTypeResponse
{
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var int|null
     */
    public ?int $declaredRepeatWindowSeconds;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var bool|null
     */
    public ?bool $essential;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $meterId;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * The operator's window; null: the declared one is in force
     *
     * @var int|null
     */
    public ?int $repeatWindowSeconds;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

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
     * @return int|null
     */
    public function getDeclaredRepeatWindowSeconds(): ?int
    {
        return $this->declaredRepeatWindowSeconds ?? null;
    }
    /**
     * @param int|null $declaredRepeatWindowSeconds
     */
    public function setDeclaredRepeatWindowSeconds(?int $declaredRepeatWindowSeconds): self
    {
        $this->declaredRepeatWindowSeconds = $declaredRepeatWindowSeconds;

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
    public function getEssential(): ?bool
    {
        return $this->essential ?? null;
    }
    /**
     * @param bool|null $essential
     */
    public function setEssential(?bool $essential): self
    {
        $this->essential = $essential;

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
    public function getMeterId(): ?string
    {
        return $this->meterId ?? null;
    }
    /**
     * @param string|null $meterId
     */
    public function setMeterId(?string $meterId): self
    {
        $this->meterId = $meterId;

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
     * @return int|null
     */
    public function getRepeatWindowSeconds(): ?int
    {
        return $this->repeatWindowSeconds ?? null;
    }
    /**
     * @param int|null $repeatWindowSeconds
     */
    public function setRepeatWindowSeconds(?int $repeatWindowSeconds): self
    {
        $this->repeatWindowSeconds = $repeatWindowSeconds;

        return $this;
    }
}