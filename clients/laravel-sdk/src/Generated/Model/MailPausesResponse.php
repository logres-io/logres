<?php

namespace Logres\Generated\Model;

class MailPausesResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<MailPauseResponse>|null
     */
    public ?array $pauses;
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
     * @return list<MailPauseResponse>|null
     */
    public function getPauses(): ?array
    {
        return $this->pauses ?? null;
    }
    /**
     * @param list<MailPauseResponse>|null $pauses
     */
    public function setPauses(?array $pauses): self
    {
        $this->pauses = $pauses;

        return $this;
    }
}