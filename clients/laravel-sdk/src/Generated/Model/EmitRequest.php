<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class EmitRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $data;
    /**
     * @var Event|null
     */
    public ?Event $event;
    /**
     * @var string|null
     */
    public ?string $functionId;
    /**
     * @var int|null
     */
    public ?int $version;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'data' => 'data', 'event' => 'event', 'functionId' => 'functionId', 'version' => 'version'];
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
    public function getData(): ?string
    {
        return $this->data ?? null;
    }
    /**
     * @param string|null $data
     */
    public function setData(?string $data): self
    {
        $this->data = $data;

        return $this;
    }
    /**
     * @return Event|null
     */
    public function getEvent(): ?\Logres\Generated\Model\Event
    {
        return $this->event ?? null;
    }
    /**
     * @param Event|null $event
     */
    public function setEvent(?\Logres\Generated\Model\Event $event): self
    {
        $this->event = $event;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getFunctionId(): ?string
    {
        return $this->functionId ?? null;
    }
    /**
     * @param string|null $functionId
     */
    public function setFunctionId(?string $functionId): self
    {
        $this->functionId = $functionId;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getVersion(): ?int
    {
        return $this->version ?? null;
    }
    /**
     * @param int|null $version
     */
    public function setVersion(?int $version): self
    {
        $this->version = $version;

        return $this;
    }
}