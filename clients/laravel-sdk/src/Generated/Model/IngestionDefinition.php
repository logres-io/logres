<?php

namespace Logres\Generated\Model;

class IngestionDefinition
{
    /**
     * Keep the first 2 KB of a payload that failed. Off unless the client has agreed.
     *
     * @var bool|null
     */
    public ?bool $keepFailedPayloads;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var SignatureVerification|null
     */
    public ?SignatureVerification $signatureVerification;
    /**
     * Where the data comes from: {kind: http|sftp|s3|sqs|rabbitmq|database-poll|api-poll|custom, ...}
     *
     * @var mixed|null
     */
    public $source;
    /**
     * How a payload becomes records: {kind: none|csv|json|xml, ...}
     *
     * @var mixed|null
     */
    public $split;
    /**
     * @var Target|null
     */
    public ?Target $target;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return bool|null
     */
    public function getKeepFailedPayloads(): ?bool
    {
        return $this->keepFailedPayloads ?? null;
    }
    /**
     * @param bool|null $keepFailedPayloads
     */
    public function setKeepFailedPayloads(?bool $keepFailedPayloads): self
    {
        $this->keepFailedPayloads = $keepFailedPayloads;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name ?? null;
    }
    /**
     * @param string|null $name
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
    /**
     * @return SignatureVerification|null
     */
    public function getSignatureVerification(): ?\Logres\Generated\Model\SignatureVerification
    {
        return $this->signatureVerification ?? null;
    }
    /**
     * @param SignatureVerification|null $signatureVerification
     */
    public function setSignatureVerification(?\Logres\Generated\Model\SignatureVerification $signatureVerification): self
    {
        $this->signatureVerification = $signatureVerification;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getSource()
    {
        return $this->source ?? null;
    }
    /**
     * @param mixed|null $source
     */
    public function setSource($source): self
    {
        $this->source = $source;

        return $this;
    }
    /**
     * @return mixed|null
     */
    public function getSplit()
    {
        return $this->split ?? null;
    }
    /**
     * @param mixed|null $split
     */
    public function setSplit($split): self
    {
        $this->split = $split;

        return $this;
    }
    /**
     * @return Target|null
     */
    public function getTarget(): ?\Logres\Generated\Model\Target
    {
        return $this->target ?? null;
    }
    /**
     * @param Target|null $target
     */
    public function setTarget(?\Logres\Generated\Model\Target $target): self
    {
        $this->target = $target;

        return $this;
    }
}