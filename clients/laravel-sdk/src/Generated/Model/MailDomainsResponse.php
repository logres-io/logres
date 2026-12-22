<?php

namespace Logres\Generated\Model;

class MailDomainsResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var list<MailDomainResponse>|null
     */
    public ?array $domains;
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
     * @return list<MailDomainResponse>|null
     */
    public function getDomains(): ?array
    {
        return $this->domains ?? null;
    }
    /**
     * @param list<MailDomainResponse>|null $domains
     */
    public function setDomains(?array $domains): self
    {
        $this->domains = $domains;

        return $this;
    }
}