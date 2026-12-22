<?php

namespace Logres\Generated\Model;

class ClientStateOffboarding
{
    /**
     * When the operator announced it
     *
     * @var \DateTime|null
     */
    public ?\DateTime $announcedAt;
    /**
     * When the application claimed it; absent before a claim
     *
     * @var \DateTime|null
     */
    public ?\DateTime $claimedAt;
    /**
     * The offboarding's id (cof_...)
     *
     * @var string|null
     */
    public ?string $id;
    /**
     * By when the application must have destroyed the client's data and key
     *
     * @var \DateTime|null
     */
    public ?\DateTime $offboardDate;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return \DateTime|null
     */
    public function getAnnouncedAt(): ?\DateTime
    {
        return $this->announcedAt ?? null;
    }
    /**
     * @param \DateTime|null $announcedAt
     */
    public function setAnnouncedAt(?\DateTime $announcedAt): self
    {
        $this->announcedAt = $announcedAt;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getClaimedAt(): ?\DateTime
    {
        return $this->claimedAt ?? null;
    }
    /**
     * @param \DateTime|null $claimedAt
     */
    public function setClaimedAt(?\DateTime $claimedAt): self
    {
        $this->claimedAt = $claimedAt;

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
     * @return \DateTime|null
     */
    public function getOffboardDate(): ?\DateTime
    {
        return $this->offboardDate ?? null;
    }
    /**
     * @param \DateTime|null $offboardDate
     */
    public function setOffboardDate(?\DateTime $offboardDate): self
    {
        $this->offboardDate = $offboardDate;

        return $this;
    }
}