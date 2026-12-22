<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class SetMailLimitRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * DROP (the default) or HOLD until the window allows it
     *
     * @var string|null
     */
    public ?string $action;
    /**
     * APPLICATION and SUBDOMAIN
     *
     * @var string|null
     */
    public ?string $applicationCode;
    /**
     * The client's id or identifier; absent: every client, each counted on its own
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $level;
    /**
     * @var int|null
     */
    public ?int $perDay;
    /**
     * @var int|null
     */
    public ?int $perHour;
    /**
     * @var int|null
     */
    public ?int $perMonth;
    /**
     * SUBDOMAIN
     *
     * @var string|null
     */
    public ?string $subdomain;
    /**
     * TYPE
     *
     * @var string|null
     */
    public ?string $typeCode;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'action' => 'action', 'applicationCode' => 'applicationCode', 'clientId' => 'clientId', 'level' => 'level', 'perDay' => 'perDay', 'perHour' => 'perHour', 'perMonth' => 'perMonth', 'subdomain' => 'subdomain', 'typeCode' => 'typeCode'];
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
    public function getAction(): ?string
    {
        return $this->action ?? null;
    }
    /**
     * @param string|null $action
     */
    public function setAction(?string $action): self
    {
        $this->action = $action;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplicationCode(): ?string
    {
        return $this->applicationCode ?? null;
    }
    /**
     * @param string|null $applicationCode
     */
    public function setApplicationCode(?string $applicationCode): self
    {
        $this->applicationCode = $applicationCode;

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
    public function getLevel(): ?string
    {
        return $this->level ?? null;
    }
    /**
     * @param string|null $level
     */
    public function setLevel(?string $level): self
    {
        $this->level = $level;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPerDay(): ?int
    {
        return $this->perDay ?? null;
    }
    /**
     * @param int|null $perDay
     */
    public function setPerDay(?int $perDay): self
    {
        $this->perDay = $perDay;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPerHour(): ?int
    {
        return $this->perHour ?? null;
    }
    /**
     * @param int|null $perHour
     */
    public function setPerHour(?int $perHour): self
    {
        $this->perHour = $perHour;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getPerMonth(): ?int
    {
        return $this->perMonth ?? null;
    }
    /**
     * @param int|null $perMonth
     */
    public function setPerMonth(?int $perMonth): self
    {
        $this->perMonth = $perMonth;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubdomain(): ?string
    {
        return $this->subdomain ?? null;
    }
    /**
     * @param string|null $subdomain
     */
    public function setSubdomain(?string $subdomain): self
    {
        $this->subdomain = $subdomain;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getTypeCode(): ?string
    {
        return $this->typeCode ?? null;
    }
    /**
     * @param string|null $typeCode
     */
    public function setTypeCode(?string $typeCode): self
    {
        $this->typeCode = $typeCode;

        return $this;
    }
}