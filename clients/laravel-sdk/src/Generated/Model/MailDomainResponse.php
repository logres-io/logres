<?php

namespace Logres\Generated\Model;

class MailDomainResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $checkedAt;
    /**
     * Absent: a domain of the platform's own
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $domain;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var bool|null
     */
    public ?bool $ownershipFound;
    /**
     * Each provider's status for the domain
     *
     * @var iterable<string, string>|null
     */
    public ?iterable $providers;
    /**
     * The DNS records to publish
     *
     * @var list<DNSRecord>|null
     */
    public ?array $records;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $verifiedAt;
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
     * @return \DateTime|null
     */
    public function getCheckedAt(): ?\DateTime
    {
        return $this->checkedAt ?? null;
    }
    /**
     * @param \DateTime|null $checkedAt
     */
    public function setCheckedAt(?\DateTime $checkedAt): self
    {
        $this->checkedAt = $checkedAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDomain(): ?string
    {
        return $this->domain ?? null;
    }
    /**
     * @param string|null $domain
     */
    public function setDomain(?string $domain): self
    {
        $this->domain = $domain;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id ?? null;
    }
    /**
     * @param string|null $id
     */
    public function setId(?string $id): self
    {
        $this->id = $id;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getOwnershipFound(): ?bool
    {
        return $this->ownershipFound ?? null;
    }
    /**
     * @param bool|null $ownershipFound
     */
    public function setOwnershipFound(?bool $ownershipFound): self
    {
        $this->ownershipFound = $ownershipFound;

        return $this;
    }
    /**
     * @return iterable<string, string>|null
     */
    public function getProviders(): ?iterable
    {
        return $this->providers ?? null;
    }
    /**
     * @param iterable<string, string>|null $providers
     */
    public function setProviders(?iterable $providers): self
    {
        $this->providers = $providers;

        return $this;
    }
    /**
     * @return list<DNSRecord>|null
     */
    public function getRecords(): ?array
    {
        return $this->records ?? null;
    }
    /**
     * @param list<DNSRecord>|null $records
     */
    public function setRecords(?array $records): self
    {
        $this->records = $records;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }
    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getVerifiedAt(): ?\DateTime
    {
        return $this->verifiedAt ?? null;
    }
    /**
     * @param \DateTime|null $verifiedAt
     */
    public function setVerifiedAt(?\DateTime $verifiedAt): self
    {
        $this->verifiedAt = $verifiedAt;

        return $this;
    }
}