<?php

namespace Logres\Generated\Model;

class Version
{
    /**
     * @var int|null
     */
    public ?int $abi;
    /**
     * @var mixed|null
     */
    public $describe;
    /**
     * @var string|null
     */
    public ?string $digest;
    /**
     * @var int|null
     */
    public ?int $number;
    /**
     * @var list<string>|null
     */
    public ?array $roles;
    /**
     * @var string|null
     */
    public ?string $runtime;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getAbi(): ?int
    {
        return $this->abi ?? null;
    }
    /**
     * @param int|null $abi
     */
    public function setAbi(?int $abi): self
    {
        $this->abi = $abi;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getDescribe()
    {
        return $this->describe ?? null;
    }
    /**
     * @param mixed|null $describe
     */
    public function setDescribe($describe): self
    {
        $this->describe = $describe;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDigest(): ?string
    {
        return $this->digest ?? null;
    }
    /**
     * @param string|null $digest
     */
    public function setDigest(?string $digest): self
    {
        $this->digest = $digest;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getNumber(): ?int
    {
        return $this->number ?? null;
    }
    /**
     * @param int|null $number
     */
    public function setNumber(?int $number): self
    {
        $this->number = $number;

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
    public function getRuntime(): ?string
    {
        return $this->runtime ?? null;
    }
    /**
     * @param string|null $runtime
     */
    public function setRuntime(?string $runtime): self
    {
        $this->runtime = $runtime;

        return $this;
    }
}