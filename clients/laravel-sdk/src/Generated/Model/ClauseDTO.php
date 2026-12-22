<?php

namespace Logres\Generated\Model;

class ClauseDTO
{
    /**
     * @var string|null
     */
    public ?string $attribute;
    /**
     * @var string|null
     */
    public ?string $op;
    /**
     * @var list<string>|null
     */
    public ?array $values;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAttribute(): ?string
    {
        return $this->attribute ?? null;
    }
    /**
     * @param string|null $attribute
     */
    public function setAttribute(?string $attribute): self
    {
        $this->attribute = $attribute;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getOp(): ?string
    {
        return $this->op ?? null;
    }
    /**
     * @param string|null $op
     */
    public function setOp(?string $op): self
    {
        $this->op = $op;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getValues(): ?array
    {
        return $this->values ?? null;
    }
    /**
     * @param list<string>|null $values
     */
    public function setValues(?array $values): self
    {
        $this->values = $values;

        return $this;
    }
}