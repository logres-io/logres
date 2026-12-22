<?php

namespace Logres\Generated\Model;

class SyncUsersResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var int|null
     */
    public ?int $created;
    /**
     * @var int|null
     */
    public ?int $deleted;
    /**
     * Emails whose passwordHash was ignored because the user already exists (omitted when none)
     *
     * @var list<string>|null
     */
    public ?array $passwordHashIgnored;
    /**
     * @var list<string>|null
     */
    public ?array $syncedEmails;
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
    public function getSyncedEmails(): ?array
    {
        return $this->syncedEmails ?? null;
    }
    /**
     * @param list<string>|null $syncedEmails
     */
    public function setSyncedEmails(?array $syncedEmails): self
    {
        $this->syncedEmails = $syncedEmails;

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