<?php

namespace Logres\Generated\Model;

class FireNowResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $id;
    /**
     * @var string|null
     */
    public ?string $instanceId;
    /**
     * @var string|null
     */
    public ?string $scheduledJobId;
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
     * @return string|null
     */
    public function getInstanceId(): ?string
    {
        return $this->instanceId ?? null;
    }
    /**
     * @param string|null $instanceId
     */
    public function setInstanceId(?string $instanceId): self
    {
        $this->instanceId = $instanceId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getScheduledJobId(): ?string
    {
        return $this->scheduledJobId ?? null;
    }
    /**
     * @param string|null $scheduledJobId
     */
    public function setScheduledJobId(?string $scheduledJobId): self
    {
        $this->scheduledJobId = $scheduledJobId;

        return $this;
    }
}