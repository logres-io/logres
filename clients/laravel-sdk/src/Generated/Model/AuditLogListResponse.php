<?php

namespace Logres\Generated\Model;

class AuditLogListResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<AuditLogResponse>|null
     */
    public ?array $auditLogs;
    /**
     * @var bool|null
     */
    public ?bool $hasMore;
    /**
     * @var string|null
     */
    public ?string $nextCursor;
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
     * @return list<AuditLogResponse>|null
     */
    public function getAuditLogs(): ?array
    {
        return $this->auditLogs ?? null;
    }
    /**
     * @param list<AuditLogResponse>|null $auditLogs
     */
    public function setAuditLogs(?array $auditLogs): self
    {
        $this->auditLogs = $auditLogs;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHasMore(): ?bool
    {
        return $this->hasMore ?? null;
    }
    /**
     * @param bool|null $hasMore
     */
    public function setHasMore(?bool $hasMore): self
    {
        $this->hasMore = $hasMore;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getNextCursor(): ?string
    {
        return $this->nextCursor ?? null;
    }
    /**
     * @param string|null $nextCursor
     */
    public function setNextCursor(?string $nextCursor): self
    {
        $this->nextCursor = $nextCursor;

        return $this;
    }
}