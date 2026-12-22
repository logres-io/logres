<?php

namespace Logres\Generated\Model;

class DocListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<AppDocsGroup>|null
     */
    public ?array $applications;
    /**
     * @var list<DocSummary>|null
     */
    public ?array $platform;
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
     * @return list<AppDocsGroup>|null
     */
    public function getApplications(): ?array
    {
        return $this->applications ?? null;
    }
    /**
     * @param list<AppDocsGroup>|null $applications
     */
    public function setApplications(?array $applications): self
    {
        $this->applications = $applications;

        return $this;
    }
    /**
     * @return list<DocSummary>|null
     */
    public function getPlatform(): ?array
    {
        return $this->platform ?? null;
    }
    /**
     * @param list<DocSummary>|null $platform
     */
    public function setPlatform(?array $platform): self
    {
        $this->platform = $platform;

        return $this;
    }
}