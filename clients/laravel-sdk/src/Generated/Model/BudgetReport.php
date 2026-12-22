<?php

namespace Logres\Generated\Model;

class BudgetReport
{
    /**
     * @var int|null
     */
    public ?int $budgetBytes;
    /**
     * @var int|null
     */
    public ?int $compiledBytes;
    /**
     * @var int|null
     */
    public ?int $evictions;
    /**
     * @var int|null
     */
    public ?int $limitBytes;
    /**
     * @var int|null
     */
    public ?int $linearBytes;
    /**
     * @var int|null
     */
    public ?int $loaded;
    /**
     * @var int|null
     */
    public ?int $refused;
    /**
     * @var int|null
     */
    public ?int $reserveBytes;
    /**
     * @var int|null
     */
    public ?int $rssBytes;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getBudgetBytes(): ?int
    {
        return $this->budgetBytes ?? null;
    }
    /**
     * @param int|null $budgetBytes
     */
    public function setBudgetBytes(?int $budgetBytes): self
    {
        $this->budgetBytes = $budgetBytes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getCompiledBytes(): ?int
    {
        return $this->compiledBytes ?? null;
    }
    /**
     * @param int|null $compiledBytes
     */
    public function setCompiledBytes(?int $compiledBytes): self
    {
        $this->compiledBytes = $compiledBytes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getEvictions(): ?int
    {
        return $this->evictions ?? null;
    }
    /**
     * @param int|null $evictions
     */
    public function setEvictions(?int $evictions): self
    {
        $this->evictions = $evictions;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getLimitBytes(): ?int
    {
        return $this->limitBytes ?? null;
    }
    /**
     * @param int|null $limitBytes
     */
    public function setLimitBytes(?int $limitBytes): self
    {
        $this->limitBytes = $limitBytes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getLinearBytes(): ?int
    {
        return $this->linearBytes ?? null;
    }
    /**
     * @param int|null $linearBytes
     */
    public function setLinearBytes(?int $linearBytes): self
    {
        $this->linearBytes = $linearBytes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getLoaded(): ?int
    {
        return $this->loaded ?? null;
    }
    /**
     * @param int|null $loaded
     */
    public function setLoaded(?int $loaded): self
    {
        $this->loaded = $loaded;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRefused(): ?int
    {
        return $this->refused ?? null;
    }
    /**
     * @param int|null $refused
     */
    public function setRefused(?int $refused): self
    {
        $this->refused = $refused;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getReserveBytes(): ?int
    {
        return $this->reserveBytes ?? null;
    }
    /**
     * @param int|null $reserveBytes
     */
    public function setReserveBytes(?int $reserveBytes): self
    {
        $this->reserveBytes = $reserveBytes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRssBytes(): ?int
    {
        return $this->rssBytes ?? null;
    }
    /**
     * @param int|null $rssBytes
     */
    public function setRssBytes(?int $rssBytes): self
    {
        $this->rssBytes = $rssBytes;

        return $this;
    }
}