<?php

namespace Logres\Generated\Model;

class SyncProcessInputRequest
{
    /**
     * Diagram body (typically Mermaid source)
     *
     * @var string|null
     */
    public ?string $body;
    /**
     * Full code (application:subdomain:process-name)
     *
     * @var string|null
     */
    public ?string $code;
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
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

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