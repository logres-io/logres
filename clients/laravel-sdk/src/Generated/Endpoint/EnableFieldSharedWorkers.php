<?php

namespace Logres\Generated\Endpoint;

class EnableFieldSharedWorkers extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $clientId;
    protected $appCode;
    /**
     * Enable shared (non-individual) field worker accounts for one application of a client (platform administrators only; requires Decision Register reference and acknowledgement)
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     * @param null|\Logres\Generated\Model\EnableFieldSharedWorkersRequest $requestBody
     */
    public function __construct(string $clientId, string $appCode, ?\Logres\Generated\Model\EnableFieldSharedWorkersRequest $requestBody = null)
    {
        $this->clientId = $clientId;
        $this->appCode = $appCode;
        $this->body = $requestBody;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{clientId}', '{appCode}'], [rawurlencode($this->clientId), rawurlencode($this->appCode)], '/api/field-policies/{clientId}/applications/{appCode}/shared-workers');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Logres\Generated\Model\EnableFieldSharedWorkersRequest) {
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
     * @throws \Logres\Generated\Exception\EnableFieldSharedWorkersDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldSharedWorkerAppResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\FieldSharedWorkerAppResponse', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\EnableFieldSharedWorkersDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\EnableFieldSharedWorkersDefaultException(null, $response);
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