<?php

namespace Logres\Generated\Model;

class ClientStateResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The client's id (clt_...)
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * The application is enabled for the client
     *
     * @var bool|null
     */
    public ?bool $enabled;
    /**
     * When the entitlement row was created
     *
     * @var \DateTime|null
     */
    public ?\DateTime $entitledAt;
    /**
     * The client's identifier; it cannot be changed
     *
     * @var string|null
     */
    public ?string $identifier;
    /**
     * @var ClientStateOffboarding|null
     */
    public ?ClientStateOffboarding $offboarding;
    /**
     * Rises with every change to any member of this answer; 0 when it has not changed since revisions began
     *
     * @var int|null
     */
    public ?int $revision;
    /**
     * The client's status
     *
     * @var string|null
     */
    public ?string $status;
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
     * @return bool|null
     */
    public function getEnabled(): ?bool
    {
        return $this->enabled ?? null;
    }
    /**
     * @param bool|null $enabled
     */
    public function setEnabled(?bool $enabled): self
    {
        $this->enabled = $enabled;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getEntitledAt(): ?\DateTime
    {
        return $this->entitledAt ?? null;
    }
    /**
     * @param \DateTime|null $entitledAt
     */
    public function setEntitledAt(?\DateTime $entitledAt): self
    {
        $this->entitledAt = $entitledAt;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIdentifier(): ?string
    {
        return $this->identifier ?? null;
    }
    /**
     * @param string|null $identifier
     */
    public function setIdentifier(?string $identifier): self
    {
        $this->identifier = $identifier;

        return $this;
    }
    /**
     * @return ClientStateOffboarding|null
     */
    public function getOffboarding(): ?\Logres\Generated\Model\ClientStateOffboarding
    {
        return $this->offboarding ?? null;
    }
    /**
     * @param ClientStateOffboarding|null $offboarding
     */
    public function setOffboarding(?\Logres\Generated\Model\ClientStateOffboarding $offboarding): self
    {
        $this->offboarding = $offboarding;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRevision(): ?int
    {
        return $this->revision ?? null;
    }
    /**
     * @param int|null $revision
     */
    public function setRevision(?int $revision): self
    {
        $this->revision = $revision;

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
}