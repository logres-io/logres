<?php

namespace Logres\Generated\Model;

class AppDocsGroup
{
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var string|null
     */
    public ?string $applicationName;
    /**
     * @var list<DocSummary>|null
     */
    public ?array $docs;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationName(): ?string
    {
        return $this->applicationName ?? null;
    }
    /**
     * @param string|null $applicationName
     */
    public function setApplicationName(?string $applicationName): self
    {
        $this->applicationName = $applicationName;

        return $this;
    }
    /**
     * @return list<DocSummary>|null
     */
    public function getDocs(): ?array
    {
        return $this->docs ?? null;
    }
    /**
     * @param list<DocSummary>|null $docs
     */
    public function setDocs(?array $docs): self
    {
        $this->docs = $docs;

        return $this;
    }
}