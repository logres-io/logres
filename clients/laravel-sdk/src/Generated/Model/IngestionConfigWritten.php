<?php

namespace Logres\Generated\Model;

class IngestionConfigWritten
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The codes of every ingestion of the application and client that names the entry, which the value was checked against
     *
     * @var list<string>|null
     */
    public ?array $ingestions;
    /**
     * The entry's key; absent while the settings are inline
     *
     * @var string|null
     */
    public ?string $key;
    /**
     * Why the entry is INVALID
     *
     * @var list<FieldError>|null
     */
    public ?array $problems;
    /**
     * A value is checked against the kind's schema when written: always for a built-in kind, for an extension's only while a live runtime reports its settings
     *
     * @var bool|null
     */
    public ?bool $schemaChecked;
    /**
     * The secret settings of the entry, for a caller who can update ingestions: the path of each setting, the name of its secret and whether the secret has a value. Never a value. Write a value with secretFields (by field) or secrets (by name)
     *
     * @var list<IngestionConfigSecret>|null
     */
    public ?array $secrets;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $updatedAt;
    /**
     * The entry: the kind's settings as an inline source holds them (an extension kind's settings are the object itself), and optionally targetUrl. Absent when there is no entry, when it is not an object, and when valueHidden
     *
     * @var iterable<string, mixed>|null
     */
    public ?iterable $value;
    /**
     * The entry exists but its value is withheld: it is shown only to a caller who can update ingestions (ingestion:update). The status and problems are shown regardless
     *
     * @var bool|null
     */
    public ?bool $valueHidden;
    /**
     * SCHEMA_UNCHECKED when no live runtime reports the kind's settings, so the value was not checked against them
     *
     * @var list<string>|null
     */
    public ?array $warnings;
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
    public function getIngestions(): ?array
    {
        return $this->ingestions ?? null;
    }
    /**
     * @param list<string>|null $ingestions
     */
    public function setIngestions(?array $ingestions): self
    {
        $this->ingestions = $ingestions;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getKey(): ?string
    {
        return $this->key ?? null;
    }
    /**
     * @param string|null $key
     */
    public function setKey(?string $key): self
    {
        $this->key = $key;

        return $this;
    }
    /**
     * @return list<FieldError>|null
     */
    public function getProblems(): ?array
    {
        return $this->problems ?? null;
    }
    /**
     * @param list<FieldError>|null $problems
     */
    public function setProblems(?array $problems): self
    {
        $this->problems = $problems;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSchemaChecked(): ?bool
    {
        return $this->schemaChecked ?? null;
    }
    /**
     * @param bool|null $schemaChecked
     */
    public function setSchemaChecked(?bool $schemaChecked): self
    {
        $this->schemaChecked = $schemaChecked;

        return $this;
    }
    /**
     * @return list<IngestionConfigSecret>|null
     */
    public function getSecrets(): ?array
    {
        return $this->secrets ?? null;
    }
    /**
     * @param list<IngestionConfigSecret>|null $secrets
     */
    public function setSecrets(?array $secrets): self
    {
        $this->secrets = $secrets;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }
    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt ?? null;
    }
    /**
     * @param \DateTime|null $updatedAt
     */
    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
    /**
     * @return iterable<string, mixed>|null
     */
    public function getValue(): ?iterable
    {
        return $this->value ?? null;
    }
    /**
     * @param iterable<string, mixed>|null $value
     */
    public function setValue(?iterable $value): self
    {
        $this->value = $value;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getValueHidden(): ?bool
    {
        return $this->valueHidden ?? null;
    }
    /**
     * @param bool|null $valueHidden
     */
    public function setValueHidden(?bool $valueHidden): self
    {
        $this->valueHidden = $valueHidden;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getWarnings(): ?array
    {
        return $this->warnings ?? null;
    }
    /**
     * @param list<string>|null $warnings
     */
    public function setWarnings(?array $warnings): self
    {
        $this->warnings = $warnings;

        return $this;
    }
}