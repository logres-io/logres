<?php

namespace Logres\Generated\Endpoint;

class IngestionRuntimeReleaseLeases extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    /**
     * @param null|\Logres\Generated\Model\ReleaseRequest $requestBody
     */
    public function __construct(?\Logres\Generated\Model\ReleaseRequest $requestBody = null)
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
        return '/api/ingestion-runtime/v1/leases/release';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Logres\Generated\Model\ReleaseRequest) {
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
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesForbiddenException
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesConflictException
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesUnprocessableEntityException
     * @throws \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesInternalServerErrorException
     *
     * @return null|\Logres\Generated\Model\ReleaseResponse
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Logres\Generated\Model\ReleaseResponse', 'json');
        }
        if (is_null($contentType) === false && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesForbiddenException($serializer->deserialize($body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesConflictException($serializer->deserialize($body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if (is_null($contentType) === false && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesUnprocessableEntityException($serializer->deserialize($body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
        if (is_null($contentType) === false && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Logres\Generated\Exception\IngestionRuntimeReleaseLeasesInternalServerErrorException($serializer->deserialize($body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}