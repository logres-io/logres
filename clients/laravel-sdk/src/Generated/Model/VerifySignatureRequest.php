<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class VerifySignatureRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Optional filename for manifest entry matching (detached fcsig-v1 or multi-file signed ZIP extraction)
     *
     * @var string|null
     */
    public ?string $filename;
    /**
     * Base64-encoded payload bytes (or attached signed bundle: signed ZIP, .p7m, or inline PGP message)
     *
     * @var string|null
     */
    public ?string $payloadBase64;
    /**
     * Base64-encoded detached signature (.fcsig.json, .p7s, or .asc/.sig) when signatureVerification.attached is false
     *
     * @var string|null
     */
    public ?string $signatureBase64;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'filename' => 'filename', 'payloadBase64' => 'payloadBase64', 'signatureBase64' => 'signatureBase64'];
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
    public function getFilename(): ?string
    {
        return $this->filename ?? null;
    }
    /**
     * @param string|null $filename
     */
    public function setFilename(?string $filename): self
    {
        $this->filename = $filename;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPayloadBase64(): ?string
    {
        return $this->payloadBase64 ?? null;
    }
    /**
     * @param string|null $payloadBase64
     */
    public function setPayloadBase64(?string $payloadBase64): self
    {
        $this->payloadBase64 = $payloadBase64;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSignatureBase64(): ?string
    {
        return $this->signatureBase64 ?? null;
    }
    /**
     * @param string|null $signatureBase64
     */
    public function setSignatureBase64(?string $signatureBase64): self
    {
        $this->signatureBase64 = $signatureBase64;

        return $this;
    }
}