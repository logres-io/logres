<?php

namespace Logres\Generated\Model;

class BulkIssuedFieldBadge
{
    /**
     * @var FieldBadgeResponse|null
     */
    public ?FieldBadgeResponse $badge;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $token;
    /**
     * @var string|null
     */
    public ?string $workerCode;
    /**
     * @var string|null
     */
    public ?string $workerId;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return FieldBadgeResponse|null
     */
    public function getBadge(): ?\Logres\Generated\Model\FieldBadgeResponse
    {
        return $this->badge ?? null;
    }
    /**
     * @param FieldBadgeResponse|null $badge
     */
    public function setBadge(?\Logres\Generated\Model\FieldBadgeResponse $badge): self
    {
        $this->badge = $badge;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getToken(): ?string
    {
        return $this->token ?? null;
    }
    /**
     * @param string|null $token
     */
    public function setToken(?string $token): self
    {
        $this->token = $token;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getWorkerCode(): ?string
    {
        return $this->workerCode ?? null;
    }
    /**
     * @param string|null $workerCode
     */
    public function setWorkerCode(?string $workerCode): self
    {
        $this->workerCode = $workerCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getWorkerId(): ?string
    {
        return $this->workerId ?? null;
    }
    /**
     * @param string|null $workerId
     */
    public function setWorkerId(?string $workerId): self
    {
        $this->workerId = $workerId;

        return $this;
    }
}