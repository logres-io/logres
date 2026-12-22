<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class UpdateProcessRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $body;
    /**
     * @var string|null
     */
    public ?string $description;
    /**
     * @var string|null
     */
    public ?string $diagramType;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var list<string>|null
     */
    public ?array $tags;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'body' => 'body', 'description' => 'description', 'diagramType' => 'diagramType', 'name' => 'name', 'tags' => 'tags'];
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
     * @return string|null
     */
    public function getBody(): ?string
    {
        return $this->body ?? null;
    }
    /**
     * @param string|null $body
     */
    public function setBody(?string $body): self
    {
        $this->body = $body;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDiagramType(): ?string
    {
        return $this->diagramType ?? null;
    }
    /**
     * @param string|null $diagramType
     */
    public function setDiagramType(?string $diagramType): self
    {
        $this->diagramType = $diagramType;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getTags(): ?array
    {
        return $this->tags ?? null;
    }
    /**
     * @param list<string>|null $tags
     */
    public function setTags(?array $tags): self
    {
        $this->tags = $tags;

        return $this;
    }
}