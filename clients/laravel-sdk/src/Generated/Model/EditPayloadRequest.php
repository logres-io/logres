<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class EditPayloadRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The new payload text (UTF-8; at most the largest payload the deployment accepts: FC_PAYLOAD_MAX_BYTES while payloads are offloaded (a payload store with FC_PAYLOAD_TABLE_WRITES on), else FC_PAYLOAD_INLINE_MAX_BYTES (1 MiB by default), refused 400 PAYLOAD_TOO_LARGE; valid JSON when the content type is JSON)
     *
     * @var string|null
     */
    public ?string $payload;
    /**
     * New media type; omit to keep the job's
     *
     * @var string|null
     */
    public ?string $payloadContentType;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'payload' => 'payload', 'payloadContentType' => 'payloadContentType'];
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
    public function getPayload(): ?string
    {
        return $this->payload ?? null;
    }
    /**
     * @param string|null $payload
     */
    public function setPayload(?string $payload): self
    {
        $this->payload = $payload;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPayloadContentType(): ?string
    {
        return $this->payloadContentType ?? null;
    }
    /**
     * @param string|null $payloadContentType
     */
    public function setPayloadContentType(?string $payloadContentType): self
    {
        $this->payloadContentType = $payloadContentType;

        return $this;
    }
}