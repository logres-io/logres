<?php

namespace Logres\Generated\Model;

class PortalUserListResponse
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
    public ?int $page;
    /**
     * @var list<PortalUserListItem>|null
     */
    public ?array $portalUsers;
    /**
     * @var int|null
     */
    public ?int $size;
    /**
     * @var int|null
     */
    public ?int $total;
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
    public function getPage(): ?int
    {
        return $this->page ?? null;
    }
    /**
     * @param int|null $page
     */
    public function setPage(?int $page): self
    {
        $this->page = $page;

        return $this;
    }
    /**
     * @return list<PortalUserListItem>|null
     */
    public function getPortalUsers(): ?array
    {
        return $this->portalUsers ?? null;
    }
    /**
     * @param list<PortalUserListItem>|null $portalUsers
     */
    public function setPortalUsers(?array $portalUsers): self
    {
        $this->portalUsers = $portalUsers;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getSize(): ?int
    {
        return $this->size ?? null;
    }
    /**
     * @param int|null $size
     */
    public function setSize(?int $size): self
    {
        $this->size = $size;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getTotal(): ?int
    {
        return $this->total ?? null;
    }
    /**
     * @param int|null $total
     */
    public function setTotal(?int $total): self
    {
        $this->total = $total;

        return $this;
    }
}