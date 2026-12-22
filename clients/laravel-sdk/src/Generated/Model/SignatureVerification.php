<?php

namespace Logres\Generated\Model;

class SignatureVerification
{
    /**
     * For cms/pgp: allow legacy SHA-1 digests (off by default)
     *
     * @var bool|null
     */
    public ?bool $allowLegacySha1;
    /**
     * True for self-contained signed bundles (signed ZIP for fcsig-v1, .p7m for cms, inline message for pgp); false for detached sidecars
     *
     * @var bool|null
     */
    public ?bool $attached;
    /**
     * Detached signature file suffix for file sources when attached is false (e.g. .p7s, .fcsig.json, .asc)
     *
     * @var string|null
     */
    public ?string $detachedSuffix;
    /**
     * For fcsig-v1: required manifest issuer claim
     *
     * @var string|null
     */
    public ?string $expectedIssuer;
    /**
     * For fcsig-v1: required manifest purpose claim
     *
     * @var string|null
     */
    public ?string $expectedPurpose;
    /**
     * Signature format: fcsig-v1, cms (SAP SSF/STRUST PKCS#7), or pgp (OpenPGP)
     *
     * @var string|null
     */
    public ?string $format;
    /**
     * JWKS URL for fcsig-v1 verification (https)
     *
     * @var string|null
     */
    public ?string $jwksUrl;
    /**
     * Optional signer fingerprint pin (64-char SHA-256 hex for cms, 40-char hex for pgp)
     *
     * @var string|null
     */
    public ?string $pinFingerprint;
    /**
     * fcsig-v1 algorithm policy: classical (default), hybrid (classical + ML-DSA-65), or pq
     *
     * @var string|null
     */
    public ?string $policy;
    /**
     * For cms: treat trustSecret PEM as CA roots instead of pinned leaf certificates
     *
     * @var bool|null
     */
    public ?bool $trustAsCa;
    /**
     * @var SecretRef|null
     */
    public ?SecretRef $trustSecret;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return bool|null
     */
    public function getAllowLegacySha1(): ?bool
    {
        return $this->allowLegacySha1 ?? null;
    }
    /**
     * @param bool|null $allowLegacySha1
     */
    public function setAllowLegacySha1(?bool $allowLegacySha1): self
    {
        $this->allowLegacySha1 = $allowLegacySha1;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getAttached(): ?bool
    {
        return $this->attached ?? null;
    }
    /**
     * @param bool|null $attached
     */
    public function setAttached(?bool $attached): self
    {
        $this->attached = $attached;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDetachedSuffix(): ?string
    {
        return $this->detachedSuffix ?? null;
    }
    /**
     * @param string|null $detachedSuffix
     */
    public function setDetachedSuffix(?string $detachedSuffix): self
    {
        $this->detachedSuffix = $detachedSuffix;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getExpectedIssuer(): ?string
    {
        return $this->expectedIssuer ?? null;
    }
    /**
     * @param string|null $expectedIssuer
     */
    public function setExpectedIssuer(?string $expectedIssuer): self
    {
        $this->expectedIssuer = $expectedIssuer;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getExpectedPurpose(): ?string
    {
        return $this->expectedPurpose ?? null;
    }
    /**
     * @param string|null $expectedPurpose
     */
    public function setExpectedPurpose(?string $expectedPurpose): self
    {
        $this->expectedPurpose = $expectedPurpose;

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
     * @return string|null
     */
    public function getJwksUrl(): ?string
    {
        return $this->jwksUrl ?? null;
    }
    /**
     * @param string|null $jwksUrl
     */
    public function setJwksUrl(?string $jwksUrl): self
    {
        $this->jwksUrl = $jwksUrl;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPinFingerprint(): ?string
    {
        return $this->pinFingerprint ?? null;
    }
    /**
     * @param string|null $pinFingerprint
     */
    public function setPinFingerprint(?string $pinFingerprint): self
    {
        $this->pinFingerprint = $pinFingerprint;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPolicy(): ?string
    {
        return $this->policy ?? null;
    }
    /**
     * @param string|null $policy
     */
    public function setPolicy(?string $policy): self
    {
        $this->policy = $policy;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getTrustAsCa(): ?bool
    {
        return $this->trustAsCa ?? null;
    }
    /**
     * @param bool|null $trustAsCa
     */
    public function setTrustAsCa(?bool $trustAsCa): self
    {
        $this->trustAsCa = $trustAsCa;

        return $this;
    }
    /**
     * @return SecretRef|null
     */
    public function getTrustSecret(): ?\Logres\Generated\Model\SecretRef
    {
        return $this->trustSecret ?? null;
    }
    /**
     * @param SecretRef|null $trustSecret
     */
    public function setTrustSecret(?\Logres\Generated\Model\SecretRef $trustSecret): self
    {
        $this->trustSecret = $trustSecret;

        return $this;
    }
}