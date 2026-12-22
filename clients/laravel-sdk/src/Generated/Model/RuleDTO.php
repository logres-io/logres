<?php

namespace Logres\Generated\Model;

class RuleDTO
{
    /**
     * @var list<ClauseDTO>|null
     */
    public ?array $clauses;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var RolloutDTO|null
     */
    public ?RolloutDTO $rollout;
    /**
     * @var mixed|null
     */
    public $value;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<ClauseDTO>|null
     */
    public function getClauses(): ?array
    {
        return $this->clauses ?? null;
    }
    /**
     * @param list<ClauseDTO>|null $clauses
     */
    public function setClauses(?array $clauses): self
    {
        $this->clauses = $clauses;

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
     * @return RolloutDTO|null
     */
    public function getRollout(): ?\Logres\Generated\Model\RolloutDTO
    {
        return $this->rollout ?? null;
    }
    /**
     * @param RolloutDTO|null $rollout
     */
    public function setRollout(?\Logres\Generated\Model\RolloutDTO $rollout): self
    {
        $this->rollout = $rollout;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getValue()
    {
        return $this->value ?? null;
    }
    /**
     * @param mixed|null $value
     */
    public function setValue($value): self
    {
        $this->value = $value;

        return $this;
    }
}