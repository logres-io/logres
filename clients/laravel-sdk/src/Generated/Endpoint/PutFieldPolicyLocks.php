<?php

namespace Logres\Generated\Endpoint;

class PutFieldPolicyLocks extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $clientId;
    /**
     * Set the members of a client's field policy its applications may not override (platform administrators only)
     * @param string $clientId A clt_ id or the client's identifier
     * @param null|\Logres\Generated\Model\PutFieldPolicyLocksRequest $requestBody
     */
    public function __construct(string $clientId, ?\Logres\Generated\Model\PutFieldPolicyLocksRequest $requestBody = null)
    {
        $this->clientId = $clientId;
        $this->body = $requestBody;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{clientId}'], [rawurlencode($this->clientId)], '/api/field-policies/{clientId}/locks');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Logres\Generated\Model\PutFieldPolicyLocksRequest) {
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
     * @throws \Logres\Generated\Exception\PutFieldPolicyLocksDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldPolicyResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\FieldPolicyResponse', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\PutFieldPolicyLocksDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\PutFieldPolicyLocksDefaultException(null, $response);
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