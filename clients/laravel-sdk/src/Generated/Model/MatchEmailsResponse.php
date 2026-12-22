<?php

namespace Logres\Generated\Model;

class MatchEmailsResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<string>|null
     */
    public ?array $invalid;
    /**
     * @var list<PrincipalResponse>|null
     */
    public ?array $matches;
    /**
     * @var list<string>|null
     */
    public ?array $unmatched;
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
     * @return list<string>|null
     */
    public function getInvalid(): ?array
    {
        return $this->invalid ?? null;
    }
    /**
     * @param list<string>|null $invalid
     */
    public function setInvalid(?array $invalid): self
    {
        $this->invalid = $invalid;

        return $this;
    }
    /**
     * @return list<PrincipalResponse>|null
     */
    public function getMatches(): ?array
    {
        return $this->matches ?? null;
    }
    /**
     * @param list<PrincipalResponse>|null $matches
     */
    public function setMatches(?array $matches): self
    {
        $this->matches = $matches;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getUnmatched(): ?array
    {
        return $this->unmatched ?? null;
    }
    /**
     * @param list<string>|null $unmatched
     */
    public function setUnmatched(?array $unmatched): self
    {
        $this->unmatched = $unmatched;

        return $this;
    }
}