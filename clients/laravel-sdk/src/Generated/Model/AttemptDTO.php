<?php

namespace Logres\Generated\Model;

class AttemptDTO
{
    /**
     * @var int|null
     */
    public ?int $attemptNumber;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $attemptedAt;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $completedAt;
    /**
     * @var int|null
     */
    public ?int $durationMillis;
    /**
     * @var string|null
     */
    public ?string $errorMessage;
    /**
     * @var string|null
     */
    public ?string $errorType;
    /**
     * @var RequestSummary|null
     */
    public ?RequestSummary $request;
    /**
     * @var string|null
     */
    public ?string $responseBody;
    /**
     * @var int|null
     */
    public ?int $responseCode;
    /**
     * @var bool|null
     */
    public ?bool $success;
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return int|null
     */
    public function getAttemptNumber(): ?int
    {
        return $this->attemptNumber ?? null;
    }
    /**
     * @param int|null $attemptNumber
     */
    public function setAttemptNumber(?int $attemptNumber): self
    {
        $this->attemptNumber = $attemptNumber;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getAttemptedAt(): ?\DateTime
    {
        return $this->attemptedAt ?? null;
    }
    /**
     * @param \DateTime|null $attemptedAt
     */
    public function setAttemptedAt(?\DateTime $attemptedAt): self
    {
        $this->attemptedAt = $attemptedAt;

        return $this;
    }
    /**
     * @return \DateTime|null
     */
    public function getCompletedAt(): ?\DateTime
    {
        return $this->completedAt ?? null;
    }
    /**
     * @param \DateTime|null $completedAt
     */
    public function setCompletedAt(?\DateTime $completedAt): self
    {
        $this->completedAt = $completedAt;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getDurationMillis(): ?int
    {
        return $this->durationMillis ?? null;
    }
    /**
     * @param int|null $durationMillis
     */
    public function setDurationMillis(?int $durationMillis): self
    {
        $this->durationMillis = $durationMillis;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getErrorMessage(): ?string
    {
        return $this->errorMessage ?? null;
    }
    /**
     * @param string|null $errorMessage
     */
    public function setErrorMessage(?string $errorMessage): self
    {
        $this->errorMessage = $errorMessage;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getErrorType(): ?string
    {
        return $this->errorType ?? null;
    }
    /**
     * @param string|null $errorType
     */
    public function setErrorType(?string $errorType): self
    {
        $this->errorType = $errorType;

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
    /**
     * @return string|null
     */
    public function getResponseBody(): ?string
    {
        return $this->responseBody ?? null;
    }
    /**
     * @param string|null $responseBody
     */
    public function setResponseBody(?string $responseBody): self
    {
        $this->responseBody = $responseBody;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getResponseCode(): ?int
    {
        return $this->responseCode ?? null;
    }
    /**
     * @param int|null $responseCode
     */
    public function setResponseCode(?int $responseCode): self
    {
        $this->responseCode = $responseCode;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getSuccess(): ?bool
    {
        return $this->success ?? null;
    }
    /**
     * @param bool|null $success
     */
    public function setSuccess(?bool $success): self
    {
        $this->success = $success;

        return $this;
    }
}