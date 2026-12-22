<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SyncMailTypesRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<SyncMailTypeRequest>|null
     */
    public ?array $mailTypes;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'mailTypes' => 'mailTypes'];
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
     * @return list<SyncMailTypeRequest>|null
     */
    public function getMailTypes(): ?array
    {
        return $this->mailTypes ?? null;
    }
    /**
     * @param list<SyncMailTypeRequest>|null $mailTypes
     */
    public function setMailTypes(?array $mailTypes): self
    {
        $this->mailTypes = $mailTypes;

        return $this;
    }
}