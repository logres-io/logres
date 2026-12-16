<?php

namespace Logres\Generated\Endpoint;

class EnableFunctionTraceContext extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $id;
    protected $context;
    /**
     * @param string $id
     * @param string $context
     * @param null|\Logres\Generated\Model\EnableTraceRequest $requestBody
     */
    public function __construct(string $id, string $context, ?\Logres\Generated\Model\EnableTraceRequest $requestBody = null)
    {
        $this->id = $id;
        $this->context = $context;
        $this->body = $requestBody;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{id}', '{context}'], [rawurlencode($this->id), rawurlencode($this->context)], '/api/functions/{id}/trace/{context}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Logres\Generated\Model\EnableTraceRequest) {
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
     *
     * @return null|\Logres\Generated\Model\TraceContextResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Logres\Generated\Model\TraceContextResponse', 'json');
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