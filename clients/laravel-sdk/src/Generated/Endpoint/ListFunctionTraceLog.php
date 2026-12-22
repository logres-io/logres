<?php

namespace Logres\Generated\Endpoint;

class ListFunctionTraceLog extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Read a function's trace records, newest first
     * @param string $id
     * @param array{
     *    "context"?: string, //Only this context
     *    "kind"?: string, //Only this record kind
     *    "level"?: string, //Only this level (debug, info, warn, error)
     *    "reference"?: string, //The author's business key, exact match
     *    "correlationId"?: string, //The request's X-Correlation-Id, exact match
     *    "invocationId"?: string, //One invocation's records
     *    "version"?: int, //Only this function version
     *    "since"?: string, //Oldest record time: RFC 3339 or unix milliseconds
     *    "until"?: string, //Newest record time: RFC 3339 or unix milliseconds
     *    "limit"?: int, //Page size, default 100, max 500
     *    "cursor"?: string, //nextCursor of the previous page
     * } $queryParameters
     */
    public function __construct(string $id, array $queryParameters = [])
    {
        $this->id = $id;
        $this->queryParameters = $queryParameters;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/api/functions/{id}/trace-log');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['context', 'kind', 'level', 'reference', 'correlationId', 'invocationId', 'version', 'since', 'until', 'limit', 'cursor']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('context', ['string']);
        $optionsResolver->addAllowedTypes('kind', ['string']);
        $optionsResolver->addAllowedTypes('level', ['string']);
        $optionsResolver->addAllowedTypes('reference', ['string']);
        $optionsResolver->addAllowedTypes('correlationId', ['string']);
        $optionsResolver->addAllowedTypes('invocationId', ['string']);
        $optionsResolver->addAllowedTypes('version', ['int']);
        $optionsResolver->addAllowedTypes('since', ['string']);
        $optionsResolver->addAllowedTypes('until', ['string']);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        $optionsResolver->addAllowedTypes('cursor', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['context' => ['style' => 'form', 'explode' => false], 'kind' => ['style' => 'form', 'explode' => false], 'level' => ['style' => 'form', 'explode' => false], 'reference' => ['style' => 'form', 'explode' => false], 'correlationId' => ['style' => 'form', 'explode' => false], 'invocationId' => ['style' => 'form', 'explode' => false], 'version' => ['style' => 'form', 'explode' => false], 'since' => ['style' => 'form', 'explode' => false], 'until' => ['style' => 'form', 'explode' => false], 'limit' => ['style' => 'form', 'explode' => false], 'cursor' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Logres\Generated\Exception\ListFunctionTraceLogDefaultException
     *
     * @return null|\Logres\Generated\Model\TraceLogResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\TraceLogResponse', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\ListFunctionTraceLogDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\ListFunctionTraceLogDefaultException(null, $response);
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