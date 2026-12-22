<?php

namespace Logres\Generated\Endpoint;

class SyncResources extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $appCode;
    /**
     * Sync an application's protected resources, such as its MCP endpoint (SDK self-registration; the payload is the set: an unlisted resource is deleted)
     * @param string $appCode Application code
     * @param null|\Logres\Generated\Model\SyncResourcesRequest $requestBody
     */
    public function __construct(string $appCode, ?\Logres\Generated\Model\SyncResourcesRequest $requestBody = null)
    {
        $this->appCode = $appCode;
        $this->body = $requestBody;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{appCode}'], [rawurlencode($this->appCode)], '/api/applications/{appCode}/resources/sync');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Logres\Generated\Model\SyncResourcesRequest) {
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
     * @throws \Logres\Generated\Exception\SyncResourcesDefaultException
     *
     * @return null|\Logres\Generated\Model\SyncResultResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\SyncResultResponse', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\SyncResourcesDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\SyncResourcesDefaultException(null, $response);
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