<?php

namespace Logres\Generated\Model;

class MailSendersResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<MailSenderResponse>|null
     */
    public ?array $senders;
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
     * @return list<MailSenderResponse>|null
     */
    public function getSenders(): ?array
    {
        return $this->senders ?? null;
    }
    /**
     * @param list<MailSenderResponse>|null $senders
     */
    public function setSenders(?array $senders): self
    {
        $this->senders = $senders;

        return $this;
    }
}