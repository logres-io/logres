<?php

namespace Logres\Generated\Model;

class DeliveryPlan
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
    public ?string $body;
    /**
     * @var iterable<string, string>|null
     */
    public ?iterable $headers;
    /**
     * @var RequestSummary|null
     */
    public ?RequestSummary $request;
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
    public function getBody(): ?string
    {
        return $this->body ?? null;
    }
    /**
     * @param string|null $body
     */
    public function setBody(?string $body): self
    {
        $this->body = $body;

        return $this;
    }
    /**
     * @return iterable<string, string>|null
     */
    public function getHeaders(): ?iterable
    {
        return $this->headers ?? null;
    }
    /**
     * @param iterable<string, string>|null $headers
     */
    public function setHeaders(?iterable $headers): self
    {
        $this->headers = $headers;

        return $this;
    }
    /**
     * @return RequestSummary|null
     */
    public function getRequest(): ?\Logres\Generated\Model\RequestSummary
    {
        return $this->request ?? null;
    }
    /**
     * @param RequestSummary|null $request
     */
    public function setRequest(?\Logres\Generated\Model\RequestSummary $request): self
    {
        $this->request = $request;

        return $this;
    }
}