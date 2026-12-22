<?php

namespace Logres\Generated\Model;

class RolloutDTO
{
    /**
     * @var string|null
     */
    public ?string $bucketBy;
    /**
     * @var int|null
     */
    public ?int $percent;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getBucketBy(): ?string
    {
        return $this->bucketBy ?? null;
    }
    /**
     * @param string|null $bucketBy
     */
    public function setBucketBy(?string $bucketBy): self
    {
        $this->bucketBy = $bucketBy;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPercent(): ?int
    {
        return $this->percent ?? null;
    }
    /**
     * @param int|null $percent
     */
    public function setPercent(?int $percent): self
    {
        $this->percent = $percent;

        return $this;
    }
}