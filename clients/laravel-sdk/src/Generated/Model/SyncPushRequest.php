<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SyncPushRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var SyncPushKeysRequest|null
     */
    public ?SyncPushKeysRequest $keys;
    /**
     * @var list<SyncPushRuleRequest>|null
     */
    public ?array $rules;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'keys' => 'keys', 'rules' => 'rules'];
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
     * @return SyncPushKeysRequest|null
     */
    public function getKeys(): ?\Logres\Generated\Model\SyncPushKeysRequest
    {
        return $this->keys ?? null;
    }
    /**
     * @param SyncPushKeysRequest|null $keys
     */
    public function setKeys(?\Logres\Generated\Model\SyncPushKeysRequest $keys): self
    {
        $this->keys = $keys;

        return $this;
    }
    /**
     * @return list<SyncPushRuleRequest>|null
     */
    public function getRules(): ?array
    {
        return $this->rules ?? null;
    }
    /**
     * @param list<SyncPushRuleRequest>|null $rules
     */
    public function setRules(?array $rules): self
    {
        $this->rules = $rules;

        return $this;
    }
}