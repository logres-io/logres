<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class PollRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * The built-in source kinds the runtime carries (http, sftp, s3, sqs, rabbitmq, database-poll, api-poll); absent is all of them. Only ingestions of a kind the runtime carries are listed to it, and a polled kind's fair share counts only the runtimes that carry it.
     *
     * @var list<string>|null
     */
    public ?array $builtinKinds;
    /**
     * The contract version the runtime speaks; the platform serves the current one and the one before it
     *
     * @var int|null
     */
    public ?int $contractVersion;
    /**
     * The runtime process, new on every start (a random UUID). While another instance that polled as this runtimeId is live (polled within one lease and has not said goodbye since), the poll is refused with 409 RUNTIME_ID_IN_USE and changes nothing. Absent: no check.
     *
     * @var string|null
     */
    public ?string $instanceId;
    /**
     * The kinds the runtime's extensions add (and camel-route)
     *
     * @var list<RuntimeKind>|null
     */
    public ?array $kinds;
    /**
     * The asking runtime; unique among running runtimes. The first poll registers the id to the calling service account; a call naming it from another account is refused with 403 RUNTIME_ID_NOT_OWNED on every runtime route.
     *
     * @var string|null
     */
    public ?string $runtimeId;
    /**
     * Where the runtime can be reached; informational, the platform never calls it
     *
     * @var string|null
     */
    public ?string $url;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'builtinKinds' => 'builtinKinds', 'contractVersion' => 'contractVersion', 'instanceId' => 'instanceId', 'kinds' => 'kinds', 'runtimeId' => 'runtimeId', 'url' => 'url'];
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
     * @return list<string>|null
     */
    public function getBuiltinKinds(): ?array
    {
        return $this->builtinKinds ?? null;
    }
    /**
     * @param list<string>|null $builtinKinds
     */
    public function setBuiltinKinds(?array $builtinKinds): self
    {
        $this->builtinKinds = $builtinKinds;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getContractVersion(): ?int
    {
        return $this->contractVersion ?? null;
    }
    /**
     * @param int|null $contractVersion
     */
    public function setContractVersion(?int $contractVersion): self
    {
        $this->contractVersion = $contractVersion;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getInstanceId(): ?string
    {
        return $this->instanceId ?? null;
    }
    /**
     * @param string|null $instanceId
     */
    public function setInstanceId(?string $instanceId): self
    {
        $this->instanceId = $instanceId;

        return $this;
    }
    /**
     * @return list<RuntimeKind>|null
     */
    public function getKinds(): ?array
    {
        return $this->kinds ?? null;
    }
    /**
     * @param list<RuntimeKind>|null $kinds
     */
    public function setKinds(?array $kinds): self
    {
        $this->kinds = $kinds;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getRuntimeId(): ?string
    {
        return $this->runtimeId ?? null;
    }
    /**
     * @param string|null $runtimeId
     */
    public function setRuntimeId(?string $runtimeId): self
    {
        $this->runtimeId = $runtimeId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url ?? null;
    }
    /**
     * @param string|null $url
     */
    public function setUrl(?string $url): self
    {
        $this->url = $url;

        return $this;
    }
}