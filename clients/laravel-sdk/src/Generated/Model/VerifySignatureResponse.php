<?php

namespace Logres\Generated\Model;

class VerifySignatureResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Cryptographic algorithms verified
     *
     * @var list<string>|null
     */
    public ?array $algorithms;
    /**
     * Base64-encoded extracted inner content for attached bundles (.p7m, inline PGP, or attached fcsig-v1 signed ZIP)
     *
     * @var string|null
     */
    public ?string $contentBase64;
    /**
     * Signature format that was verified (fcsig-v1, cms, or pgp)
     *
     * @var string|null
     */
    public ?string $format;
    /**
     * True when both a classical and post-quantum (ML-DSA-65) signature verified
     *
     * @var bool|null
     */
    public ?bool $hybrid;
    /**
     * Verified signer identity (manifest issuer, X.509 subject, or OpenPGP identity/fingerprint)
     *
     * @var string|null
     */
    public ?string $signerIdentity;
    /**
     * True when the cryptographic signature and policy checks succeeded
     *
     * @var bool|null
     */
    public ?bool $valid;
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
     * @return list<string>|null
     */
    public function getAlgorithms(): ?array
    {
        return $this->algorithms ?? null;
    }
    /**
     * @param list<string>|null $algorithms
     */
    public function setAlgorithms(?array $algorithms): self
    {
        $this->algorithms = $algorithms;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getContentBase64(): ?string
    {
        return $this->contentBase64 ?? null;
    }
    /**
     * @param string|null $contentBase64
     */
    public function setContentBase64(?string $contentBase64): self
    {
        $this->contentBase64 = $contentBase64;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getFormat(): ?string
    {
        return $this->format ?? null;
    }
    /**
     * @param string|null $format
     */
    public function setFormat(?string $format): self
    {
        $this->format = $format;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getHybrid(): ?bool
    {
        return $this->hybrid ?? null;
    }
    /**
     * @param bool|null $hybrid
     */
    public function setHybrid(?bool $hybrid): self
    {
        $this->hybrid = $hybrid;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSignerIdentity(): ?string
    {
        return $this->signerIdentity ?? null;
    }
    /**
     * @param string|null $signerIdentity
     */
    public function setSignerIdentity(?string $signerIdentity): self
    {
        $this->signerIdentity = $signerIdentity;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getValid(): ?bool
    {
        return $this->valid ?? null;
    }
    /**
     * @param bool|null $valid
     */
    public function setValid(?bool $valid): self
    {
        $this->valid = $valid;

        return $this;
    }
}