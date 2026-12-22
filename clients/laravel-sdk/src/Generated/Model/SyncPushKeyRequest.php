<?php

namespace Logres\Generated\Model;

class SyncPushKeyRequest
{
    /**
     * @var string|null
     */
    public ?string $alg;
    /**
     * Ed25519
     *
     * @var string|null
     */
    public ?string $crv;
    /**
     * The key id tickets name in their header
     *
     * @var string|null
     */
    public ?string $kid;
    /**
     * OKP
     *
     * @var string|null
     */
    public ?string $kty;
    /**
     * @var string|null
     */
    public ?string $use;
    /**
     * The public key, base64url
     *
     * @var string|null
     */
    public ?string $x;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getAlg(): ?string
    {
        return $this->alg ?? null;
    }
    /**
     * @param string|null $alg
     */
    public function setAlg(?string $alg): self
    {
        $this->alg = $alg;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCrv(): ?string
    {
        return $this->crv ?? null;
    }
    /**
     * @param string|null $crv
     */
    public function setCrv(?string $crv): self
    {
        $this->crv = $crv;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getKid(): ?string
    {
        return $this->kid ?? null;
    }
    /**
     * @param string|null $kid
     */
    public function setKid(?string $kid): self
    {
        $this->kid = $kid;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getKty(): ?string
    {
        return $this->kty ?? null;
    }
    /**
     * @param string|null $kty
     */
    public function setKty(?string $kty): self
    {
        $this->kty = $kty;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUse(): ?string
    {
        return $this->use ?? null;
    }
    /**
     * @param string|null $use
     */
    public function setUse(?string $use): self
    {
        $this->use = $use;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getX(): ?string
    {
        return $this->x ?? null;
    }
    /**
     * @param string|null $x
     */
    public function setX(?string $x): self
    {
        $this->x = $x;

        return $this;
    }
}