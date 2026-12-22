<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class MatchEmailsRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Addresses (each entry is parsed like text)
     *
     * @var list<string>|null
     */
    public ?array $emails;
    /**
     * Pasted address list: commas, semicolons, whitespace or 'Name <addr>' entries
     *
     * @var string|null
     */
    public ?string $text;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'emails' => 'emails', 'text' => 'text'];
    }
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
    public function getEmails(): ?array
    {
        return $this->emails ?? null;
    }
    /**
     * @param list<string>|null $emails
     */
    public function setEmails(?array $emails): self
    {
        $this->emails = $emails;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getText(): ?string
    {
        return $this->text ?? null;
    }
    /**
     * @param string|null $text
     */
    public function setText(?string $text): self
    {
        $this->text = $text;

        return $this;
    }
}