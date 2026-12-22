<?php

namespace Logres\Generated\Model;

class SyncResultResponse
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
     * @var int|null
     */
    public ?int $created;
    /**
     * @var int|null
     */
    public ?int $deleted;
    /**
     * Principal sync only: emails whose passwordHash was ignored because the user already exists (omitted when none)
     *
     * @var list<string>|null
     */
    public ?array $passwordHashIgnored;
    /**
     * Principal sync only: role names that are not roles and so were not assigned to anyone (lower-cased, each once, in payload order; omitted when none). The rest of the sync applied.
     *
     * @var list<string>|null
     */
    public ?array $skippedRoles;
    /**
     * @var list<string>|null
     */
    public ?array $syncedCodes;
    /**
     * @var int|null
     */
    public ?int $updated;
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
     * @return int|null
     */
    public function getCreated(): ?int
    {
        return $this->created ?? null;
    }
    /**
     * @param int|null $created
     */
    public function setCreated(?int $created): self
    {
        $this->created = $created;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getDeleted(): ?int
    {
        return $this->deleted ?? null;
    }
    /**
     * @param int|null $deleted
     */
    public function setDeleted(?int $deleted): self
    {
        $this->deleted = $deleted;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getPasswordHashIgnored(): ?array
    {
        return $this->passwordHashIgnored ?? null;
    }
    /**
     * @param list<string>|null $passwordHashIgnored
     */
    public function setPasswordHashIgnored(?array $passwordHashIgnored): self
    {
        $this->passwordHashIgnored = $passwordHashIgnored;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getSkippedRoles(): ?array
    {
        return $this->skippedRoles ?? null;
    }
    /**
     * @param list<string>|null $skippedRoles
     */
    public function setSkippedRoles(?array $skippedRoles): self
    {
        $this->skippedRoles = $skippedRoles;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getSyncedCodes(): ?array
    {
        return $this->syncedCodes ?? null;
    }
    /**
     * @param list<string>|null $syncedCodes
     */
    public function setSyncedCodes(?array $syncedCodes): self
    {
        $this->syncedCodes = $syncedCodes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getUpdated(): ?int
    {
        return $this->updated ?? null;
    }
    /**
     * @param int|null $updated
     */
    public function setUpdated(?int $updated): self
    {
        $this->updated = $updated;

        return $this;
    }
}