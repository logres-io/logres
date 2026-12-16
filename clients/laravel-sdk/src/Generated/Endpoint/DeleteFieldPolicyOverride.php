<?php

namespace Logres\Generated\Endpoint;

class DeleteFieldPolicyOverride extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $clientId;
    protected $appCode;
    /**
     * @param string $clientId A clt_ id or the client's identifier
     * @param string $appCode The application's code
     */
    public function __construct(string $clientId, string $appCode)
    {
        $this->clientId = $clientId;
        $this->appCode = $appCode;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'DELETE';
    }
    public function getUri(): string
    {
        return str_replace(['{clientId}', '{appCode}'], [rawurlencode($this->clientId), rawurlencode($this->appCode)], '/api/field-policies/{clientId}/applications/{appCode}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     *
     * @return null|\Logres\Generated\Model\FieldPolicyApplicationResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Logres\Generated\Model\FieldPolicyApplicationResponse', 'json');
        }
        if (stripos(strtolower($contentType), 'application/json') !== false) {
            return $serializer->deserialize($body, 'Logres\Generated\Model\ErrorModel', 'json');
        }
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
}