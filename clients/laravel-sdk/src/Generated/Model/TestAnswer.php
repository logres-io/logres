<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class TestAnswer implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The start of the answer; the platform keeps it only if the tested definition keeps failed payloads
     *
     * @var string|null
     */
    public ?string $excerpt;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $outcome;
    /**
     * @var int|null
     */
    public ?int $records;
    /**
     * What happened, step by step, for a person; no secret or token
     *
     * @var list<string>|null
     */
    public ?array $steps;
    public function definedProperties(): array
    {
        return ['excerpt' => 'excerpt', 'id' => 'id', 'outcome' => 'outcome', 'records' => 'records', 'steps' => 'steps'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getExcerpt(): ?string
    {
        return $this->excerpt ?? null;
    }
    /**
     * @param string|null $excerpt
     */
    public function setExcerpt(?string $excerpt): self
    {
        $this->excerpt = $excerpt;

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
    public function getOutcome(): ?string
    {
        return $this->outcome ?? null;
    }
    /**
     * @param string|null $outcome
     */
    public function setOutcome(?string $outcome): self
    {
        $this->outcome = $outcome;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRecords(): ?int
    {
        return $this->records ?? null;
    }
    /**
     * @param int|null $records
     */
    public function setRecords(?int $records): self
    {
        $this->records = $records;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getSteps(): ?array
    {
        return $this->steps ?? null;
    }
    /**
     * @param list<string>|null $steps
     */
    public function setSteps(?array $steps): self
    {
        $this->steps = $steps;

        return $this;
    }
}