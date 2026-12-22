<?php

namespace Logres\Generated\Model;

class AppUpdateBranchesResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<AppUpdateBranchResponse>|null
     */
    public ?array $branches;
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
     * @return list<AppUpdateBranchResponse>|null
     */
    public function getBranches(): ?array
    {
        return $this->branches ?? null;
    }
    /**
     * @param list<AppUpdateBranchResponse>|null $branches
     */
    public function setBranches(?array $branches): self
    {
        $this->branches = $branches;

        return $this;
    }
}