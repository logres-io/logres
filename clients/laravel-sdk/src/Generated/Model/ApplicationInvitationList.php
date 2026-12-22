<?php

namespace Logres\Generated\Model;

class ApplicationInvitationList
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<ApplicationInvitation>|null
     */
    public ?array $invitations;
    /**
     * @var int|null
     */
    public ?int $page;
    /**
     * @var int|null
     */
    public ?int $pageSize;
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
     * @return list<ApplicationInvitation>|null
     */
    public function getInvitations(): ?array
    {
        return $this->invitations ?? null;
    }
    /**
     * @param list<ApplicationInvitation>|null $invitations
     */
    public function setInvitations(?array $invitations): self
    {
        $this->invitations = $invitations;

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
     * @return int|null
     */
    public function getPageSize(): ?int
    {
        return $this->pageSize ?? null;
    }
    /**
     * @param int|null $pageSize
     */
    public function setPageSize(?int $pageSize): self
    {
        $this->pageSize = $pageSize;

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