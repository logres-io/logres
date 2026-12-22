<?php

namespace Logres\Generated\Model;

class ApplicationProvisionServiceAccountResponse
{
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * @var ApplicationServiceAccountCredentials|null
     */
    public ?ApplicationServiceAccountCredentials $serviceAccount;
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
    /**
     * @return ApplicationServiceAccountCredentials|null
     */
    public function getServiceAccount(): ?\Logres\Generated\Model\ApplicationServiceAccountCredentials
    {
        return $this->serviceAccount ?? null;
    }
    /**
     * @param ApplicationServiceAccountCredentials|null $serviceAccount
     */
    public function setServiceAccount(?\Logres\Generated\Model\ApplicationServiceAccountCredentials $serviceAccount): self
    {
        $this->serviceAccount = $serviceAccount;

        return $this;
    }
}