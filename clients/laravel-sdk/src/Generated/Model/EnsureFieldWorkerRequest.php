<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class EnsureFieldWorkerRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * Applications the worker may sign in to; granted additively
     *
     * @var list<string>|null
     */
    public ?array $appCodes;
    /**
     * New worker only; needs the impersonate permission
     *
     * @var bool|null
     */
    public ?bool $canImpersonate;
    /**
     * A clt_ id or the client's identifier
     *
     * @var string|null
     */
    public ?string $clientId;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * Only without workerCode: the caller's key for this creation, unique within the client (at most 100 characters). Repeating the request with the same key answers the worker the first one made (200, created false) instead of making another. Without a key a creation without a code is not safe to repeat
     *
     * @var string|null
     */
    public ?string $idempotencyKey;
    /**
     * New worker only: a shared (non-individual) device account; requires shared accounts enabled for every listed application
     *
     * @var bool|null
     */
    public ?bool $isShared;
    /**
     * New worker only: a test identity
     *
     * @var bool|null
     */
    public ?bool $isTest;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * Optional contact number, stored as entered; new worker only
     *
     * @var string|null
     */
    public ?string $phone;
    /**
     * @var string|null
     */
    public ?string $pin;
    /**
     * The code the worker types to sign in, unique within the client and stored in upper case (at most 64 characters); an existing code only gains the applications. Omit it and the platform generates one: three letters then the client's policy's workerCodeDigits digits (e.g. KTM482), returned as workerCode
     *
     * @var string|null
     */
    public ?string $workerCode;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'appCodes' => 'appCodes', 'canImpersonate' => 'canImpersonate', 'clientId' => 'clientId', 'email' => 'email', 'idempotencyKey' => 'idempotencyKey', 'isShared' => 'isShared', 'isTest' => 'isTest', 'name' => 'name', 'phone' => 'phone', 'pin' => 'pin', 'workerCode' => 'workerCode'];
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
    public function getAppCodes(): ?array
    {
        return $this->appCodes ?? null;
    }
    /**
     * @param list<string>|null $appCodes
     */
    public function setAppCodes(?array $appCodes): self
    {
        $this->appCodes = $appCodes;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getCanImpersonate(): ?bool
    {
        return $this->canImpersonate ?? null;
    }
    /**
     * @param bool|null $canImpersonate
     */
    public function setCanImpersonate(?bool $canImpersonate): self
    {
        $this->canImpersonate = $canImpersonate;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email ?? null;
    }
    /**
     * @param string|null $email
     */
    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getIdempotencyKey(): ?string
    {
        return $this->idempotencyKey ?? null;
    }
    /**
     * @param string|null $idempotencyKey
     */
    public function setIdempotencyKey(?string $idempotencyKey): self
    {
        $this->idempotencyKey = $idempotencyKey;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getIsShared(): ?bool
    {
        return $this->isShared ?? null;
    }
    /**
     * @param bool|null $isShared
     */
    public function setIsShared(?bool $isShared): self
    {
        $this->isShared = $isShared;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getIsTest(): ?bool
    {
        return $this->isTest ?? null;
    }
    /**
     * @param bool|null $isTest
     */
    public function setIsTest(?bool $isTest): self
    {
        $this->isTest = $isTest;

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
    public function getPhone(): ?string
    {
        return $this->phone ?? null;
    }
    /**
     * @param string|null $phone
     */
    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getPin(): ?string
    {
        return $this->pin ?? null;
    }
    /**
     * @param string|null $pin
     */
    public function setPin(?string $pin): self
    {
        $this->pin = $pin;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getWorkerCode(): ?string
    {
        return $this->workerCode ?? null;
    }
    /**
     * @param string|null $workerCode
     */
    public function setWorkerCode(?string $workerCode): self
    {
        $this->workerCode = $workerCode;

        return $this;
    }
}