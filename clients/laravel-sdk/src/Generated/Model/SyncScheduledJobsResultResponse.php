<?php

namespace Logres\Generated\Model;

class SyncScheduledJobsResultResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * @var list<string>|null
     */
    public ?array $archived;
    /**
     * @var list<string>|null
     */
    public ?array $created;
    /**
     * @var list<string>|null
     */
    public ?array $updated;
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
     * @return list<string>|null
     */
    public function getArchived(): ?array
    {
        return $this->archived ?? null;
    }
    /**
     * @param list<string>|null $archived
     */
    public function setArchived(?array $archived): self
    {
        $this->archived = $archived;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getCreated(): ?array
    {
        return $this->created ?? null;
    }
    /**
     * @param list<string>|null $created
     */
    public function setCreated(?array $created): self
    {
        $this->created = $created;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getUpdated(): ?array
    {
        return $this->updated ?? null;
    }
    /**
     * @param list<string>|null $updated
     */
    public function setUpdated(?array $updated): self
    {
        $this->updated = $updated;

        return $this;
    }
}