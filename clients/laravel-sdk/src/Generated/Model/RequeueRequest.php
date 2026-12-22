<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class RequeueRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The literal REDRIVE, confirming redriveCompleted. Without both fields, COMPLETED jobs are skipped.
     *
     * @var string|null
     */
    public ?string $confirmRedriveCompleted;
    /**
     * Dispatch job ids to reset to PENDING for re-dispatch. QUEUED and PROCESSING jobs are never reset; COMPLETED jobs only with redriveCompleted and confirmRedriveCompleted. Skipped jobs are reported, not an error.
     *
     * @var list<string>|null
     */
    public ?array $ids;
    /**
     * Also re-deliver COMPLETED jobs. Needs confirmRedriveCompleted=REDRIVE and the dispatch-job:redrive-completed permission (403 without it).
     *
     * @var bool|null
     */
    public ?bool $redriveCompleted;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'confirmRedriveCompleted' => 'confirmRedriveCompleted', 'ids' => 'ids', 'redriveCompleted' => 'redriveCompleted'];
    }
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
    public function getConfirmRedriveCompleted(): ?string
    {
        return $this->confirmRedriveCompleted ?? null;
    }
    /**
     * @param string|null $confirmRedriveCompleted
     */
    public function setConfirmRedriveCompleted(?string $confirmRedriveCompleted): self
    {
        $this->confirmRedriveCompleted = $confirmRedriveCompleted;

        return $this;
    }
    /**
     * @return list<string>|null
     */
    public function getIds(): ?array
    {
        return $this->ids ?? null;
    }
    /**
     * @param list<string>|null $ids
     */
    public function setIds(?array $ids): self
    {
        $this->ids = $ids;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRedriveCompleted(): ?bool
    {
        return $this->redriveCompleted ?? null;
    }
    /**
     * @param bool|null $redriveCompleted
     */
    public function setRedriveCompleted(?bool $redriveCompleted): self
    {
        $this->redriveCompleted = $redriveCompleted;

        return $this;
    }
}