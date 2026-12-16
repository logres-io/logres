<?php

namespace Logres\Generated\Endpoint;

class IngestionRuntimePoll extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    /**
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
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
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
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Logres\Generated\Model\PollResponse', 'json');
        }
        if (is_null($contentType) === false && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimePollForbiddenException($serializer->deserialize($body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimePollConflictException($serializer->deserialize($body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if (is_null($contentType) === false && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimePollUnprocessableEntityException($serializer->deserialize($body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if (is_null($contentType) === false && (426 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimePollUpgradeRequiredException($serializer->deserialize($body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimePollInternalServerErrorException($serializer->deserialize($body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}