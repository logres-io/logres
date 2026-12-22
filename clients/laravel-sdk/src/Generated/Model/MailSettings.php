<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class MailSettings implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Default 500
     *
     * @var int|null
     */
    public ?int $ingestBurst;
    /**
     * Answer 429 to the application's MAIL batches (its outbox keeps the rows)
     *
     * @var bool|null
     */
    public ?bool $ingestPaused;
    /**
     * Messages a second, per process (default 50)
     *
     * @var int|null
     */
    public ?int $ingestRate;
    /**
     * Deliveries to one address a day (default 100)
     *
     * @var int|null
     */
    public ?int $recipientPerDay;
    /**
     * Deliveries to one address an hour (default 20)
     *
     * @var int|null
     */
    public ?int $recipientPerHour;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'ingestBurst' => 'ingestBurst', 'ingestPaused' => 'ingestPaused', 'ingestRate' => 'ingestRate', 'recipientPerDay' => 'recipientPerDay', 'recipientPerHour' => 'recipientPerHour'];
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
     * @return int|null
     */
    public function getIngestBurst(): ?int
    {
        return $this->ingestBurst ?? null;
    }
    /**
     * @param int|null $ingestBurst
     */
    public function setIngestBurst(?int $ingestBurst): self
    {
        $this->ingestBurst = $ingestBurst;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getIngestPaused(): ?bool
    {
        return $this->ingestPaused ?? null;
    }
    /**
     * @param bool|null $ingestPaused
     */
    public function setIngestPaused(?bool $ingestPaused): self
    {
        $this->ingestPaused = $ingestPaused;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getIngestRate(): ?int
    {
        return $this->ingestRate ?? null;
    }
    /**
     * @param int|null $ingestRate
     */
    public function setIngestRate(?int $ingestRate): self
    {
        $this->ingestRate = $ingestRate;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRecipientPerDay(): ?int
    {
        return $this->recipientPerDay ?? null;
    }
    /**
     * @param int|null $recipientPerDay
     */
    public function setRecipientPerDay(?int $recipientPerDay): self
    {
        $this->recipientPerDay = $recipientPerDay;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getRecipientPerHour(): ?int
    {
        return $this->recipientPerHour ?? null;
    }
    /**
     * @param int|null $recipientPerHour
     */
    public function setRecipientPerHour(?int $recipientPerHour): self
    {
        $this->recipientPerHour = $recipientPerHour;

        return $this;
    }
}