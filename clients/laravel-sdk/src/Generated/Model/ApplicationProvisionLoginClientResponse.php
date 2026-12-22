<?php

namespace Logres\Generated\Model;

class ApplicationProvisionLoginClientResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var ApplicationLoginClientCredentials|null
     */
    public ?ApplicationLoginClientCredentials $loginClient;
    /**
     * @var string|null
     */
    public ?string $message;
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
     * @return ApplicationLoginClientCredentials|null
     */
    public function getLoginClient(): ?\Logres\Generated\Model\ApplicationLoginClientCredentials
    {
        return $this->loginClient ?? null;
    }
    /**
     * @param ApplicationLoginClientCredentials|null $loginClient
     */
    public function setLoginClient(?\Logres\Generated\Model\ApplicationLoginClientCredentials $loginClient): self
    {
        $this->loginClient = $loginClient;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message ?? null;
    }
    /**
     * @param string|null $message
     */
    public function setMessage(?string $message): self
    {
        $this->message = $message;

        return $this;
    }
}