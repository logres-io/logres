<?php

namespace Logres\Generated\Endpoint;

class IngestionRuntimePutState extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $ingestionId;
    protected $key;
    /**
     * Store a value a polled source keeps (lease holder only)
     * @param string $ingestionId
     * @param string $key
     * @param null|\Logres\Generated\Model\StateValue $requestBody
     * @param array{
     *    "runtimeId": string, //The writing runtime, which must belong to the caller's account and hold the ingestion's lease
     * } $queryParameters
     */
    public function __construct(string $ingestionId, string $key, ?\Logres\Generated\Model\StateValue $requestBody, array $queryParameters)
    {
        $this->ingestionId = $ingestionId;
        $this->key = $key;
        $this->body = $requestBody;
        $this->queryParameters = $queryParameters;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{ingestionId}', '{key}'], [rawurlencode($this->ingestionId), rawurlencode($this->key)], '/api/ingestion-runtime/v1/state/{ingestionId}/{key}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Logres\Generated\Model\StateValue) {
            return [['Content-Type' => ['application/json']], \Logres\Generated\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['runtimeId']);
        $optionsResolver->setRequired(['runtimeId']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('runtimeId', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['runtimeId' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Logres\Generated\Exception\IngestionRuntimePutStateDefaultException
     *
     * @return null|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (204 === $status) {
            return null;
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\IngestionRuntimePutStateDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\IngestionRuntimePutStateDefaultException(null, $response);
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