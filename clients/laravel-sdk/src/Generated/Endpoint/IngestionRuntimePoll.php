<?php

namespace Logres\Generated\Endpoint;

class IngestionRuntimePoll extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    /**
     * A runtime asks what it should run (ingestion runtime only)
     * @param null|\Logres\Generated\Model\PollRequest $requestBody
     */
    public function __construct(?\Logres\Generated\Model\PollRequest $requestBody = null)
    {
        $this->body = $requestBody;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/api/ingestion-runtime/v1/poll';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Logres\Generated\Model\PollRequest) {
            return [['Content-Type' => ['application/json']], \Logres\Generated\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Logres\Generated\Exception\IngestionRuntimePollForbiddenException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollConflictException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollUnprocessableEntityException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollUpgradeRequiredException
     * @throws \Logres\Generated\Exception\IngestionRuntimePollInternalServerErrorException
     *
     * @return null|\Logres\Generated\Model\PollResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\PollResponse', 'json');
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimePollForbiddenException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimePollConflictException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if ($contentType !== null && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimePollUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if ($contentType !== null && (426 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimePollUpgradeRequiredException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimePollInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        return null;
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}