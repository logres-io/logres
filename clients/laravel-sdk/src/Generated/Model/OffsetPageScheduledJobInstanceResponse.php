<?php

namespace Logres\Generated\Model;

class OffsetPageScheduledJobInstanceResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<ScheduledJobInstanceResponse>|null
     */
    public ?array $data;
    /**
     * @var int|null
     */
    public ?int $page;
    /**
     * @var int|null
     */
    public ?int $size;
    /**
     * @var int|null
     */
    public ?int $total;
    /**
     * @var int|null
     */
    public ?int $totalPages;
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
     * @return list<ScheduledJobInstanceResponse>|null
     */
    public function getData(): ?array
    {
        return $this->data ?? null;
    }
    /**
     * @param list<ScheduledJobInstanceResponse>|null $data
     */
    public function setData(?array $data): self
    {
        $this->data = $data;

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
    /**
     * @return int|null
     */
    public function getTotalPages(): ?int
    {
        return $this->totalPages ?? null;
    }
    /**
     * @param int|null $totalPages
     */
    public function setTotalPages(?int $totalPages): self
    {
        $this->totalPages = $totalPages;

        return $this;
    }
}