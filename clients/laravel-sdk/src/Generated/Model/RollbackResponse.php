<?php

namespace Logres\Generated\Model;

class RollbackResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * false when the branch was already rolled back to the embedded bundle
     *
     * @var bool|null
     */
    public ?bool $created;
    /**
     * @var AppUpdateResponse|null
     */
    public ?AppUpdateResponse $update;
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
     * @return bool|null
     */
    public function getCreated(): ?bool
    {
        return $this->created ?? null;
    }
    /**
     * @param bool|null $created
     */
    public function setCreated(?bool $created): self
    {
        $this->created = $created;

        return $this;
    }
    /**
     * @return AppUpdateResponse|null
     */
    public function getUpdate(): ?\Logres\Generated\Model\AppUpdateResponse
    {
        return $this->update ?? null;
    }
    /**
     * @param AppUpdateResponse|null $update
     */
    public function setUpdate(?\Logres\Generated\Model\AppUpdateResponse $update): self
    {
        $this->update = $update;

        return $this;
    }
}