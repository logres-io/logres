<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class IngestionEnableTraceRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * A runtime starts a capture at most this often, 1 to 60 seconds (default 5). 400 TRACE_SAMPLE_INVALID otherwise.
     *
     * @var int|null
     */
    public ?int $sampleEverySecs;
    /**
     * How long each runtime captures: 60, 300 or 900 (default 60). 400 TRACE_WINDOW_INVALID otherwise.
     *
     * @var int|null
     */
    public ?int $windowSecs;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'sampleEverySecs' => 'sampleEverySecs', 'windowSecs' => 'windowSecs'];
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
    public function getSampleEverySecs(): ?int
    {
        return $this->sampleEverySecs ?? null;
    }
    /**
     * @param int|null $sampleEverySecs
     */
    public function setSampleEverySecs(?int $sampleEverySecs): self
    {
        $this->sampleEverySecs = $sampleEverySecs;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getWindowSecs(): ?int
    {
        return $this->windowSecs ?? null;
    }
    /**
     * @param int|null $windowSecs
     */
    public function setWindowSecs(?int $windowSecs): self
    {
        $this->windowSecs = $windowSecs;

        return $this;
    }
}