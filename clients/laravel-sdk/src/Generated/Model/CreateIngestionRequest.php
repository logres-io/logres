<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class CreateIngestionRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Code of the owning application, which must be of type INTEGRATION
     *
     * @var string|null
     */
    public ?string $application;
    /**
     * The client's id (clt_...) or identifier
     *
     * @var string|null
     */
    public ?string $client;
    /**
     * Lowercase letters, digits and hyphens, unique within the application and client
     *
     * @var string|null
     */
    public ?string $code;
    /**
     * Keep the first 2 KB of a payload that failed. Off unless the client has agreed.
     *
     * @var bool|null
     */
    public ?bool $keepFailedPayloads;
    /**
     * Make the first version live. Default true; without the promote permission the first version is saved as a draft whatever this says (the answer's save says so), and someone who holds promote makes it live. false always saves a draft.
     *
     * @var bool|null
     */
    public ?bool $live;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $note;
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
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'application' => 'application', 'client' => 'client', 'code' => 'code', 'keepFailedPayloads' => 'keepFailedPayloads', 'live' => 'live', 'name' => 'name', 'note' => 'note', 'signatureVerification' => 'signatureVerification', 'source' => 'source', 'split' => 'split', 'target' => 'target'];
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
    public function getApplication(): ?string
    {
        return $this->application ?? null;
    }
    /**
     * @param string|null $application
     */
    public function setApplication(?string $application): self
    {
        $this->application = $application;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClient(): ?string
    {
        return $this->client ?? null;
    }
    /**
     * @param string|null $client
     */
    public function setClient(?string $client): self
    {
        $this->client = $client;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

        return $this;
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
     * @return bool|null
     */
    public function getLive(): ?bool
    {
        return $this->live ?? null;
    }
    /**
     * @param bool|null $live
     */
    public function setLive(?bool $live): self
    {
        $this->live = $live;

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
     * @return string|null
     */
    public function getNote(): ?string
    {
        return $this->note ?? null;
    }
    /**
     * @param string|null $note
     */
    public function setNote(?string $note): self
    {
        $this->note = $note;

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