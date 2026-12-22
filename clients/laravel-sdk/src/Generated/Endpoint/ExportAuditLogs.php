<?php

namespace Logres\Generated\Endpoint;

class ExportAuditLogs extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Export audit logs as JSON or a signed ZIP bundle
     * @param array{
     *    "format"?: string, //Export format: json (default) or zip (signed ZIP bundle with META-INF/signature.fcsig.json)
     *    "signed"?: string, //Require or disable fc-file-sig/v1 signing (defaults to signed when FC_EXPORT_SIGNING_KEY_PATH is configured)
     *    "limit"?: int, //Maximum rows to export (default 1000, max 10000)
     *    "entityType"?: string,
     *    "entityId"?: string,
     *    "principalId"?: string,
     *    "operation"?: string,
     *    "applicationIds"?: string, //CSV of application ids
     *    "clientIds"?: string, //CSV of client ids
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/zip
     */
    public function __construct(array $queryParameters = [], array $accept = [])
    {
        $this->queryParameters = $queryParameters;
        $this->accept = $accept;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/api/audit-logs/export';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, application/zip'];
        }
        return $this->accept;
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['format', 'signed', 'limit', 'entityType', 'entityId', 'principalId', 'operation', 'applicationIds', 'clientIds']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('format', ['string']);
        $optionsResolver->addAllowedTypes('signed', ['string']);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        $optionsResolver->addAllowedTypes('entityType', ['string']);
        $optionsResolver->addAllowedTypes('entityId', ['string']);
        $optionsResolver->addAllowedTypes('principalId', ['string']);
        $optionsResolver->addAllowedTypes('operation', ['string']);
        $optionsResolver->addAllowedTypes('applicationIds', ['string']);
        $optionsResolver->addAllowedTypes('clientIds', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['format' => ['style' => 'form', 'explode' => false], 'signed' => ['style' => 'form', 'explode' => false], 'limit' => ['style' => 'form', 'explode' => false], 'entityType' => ['style' => 'form', 'explode' => false], 'entityId' => ['style' => 'form', 'explode' => false], 'principalId' => ['style' => 'form', 'explode' => false], 'operation' => ['style' => 'form', 'explode' => false], 'applicationIds' => ['style' => 'form', 'explode' => false], 'clientIds' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Logres\Generated\Exception\ExportAuditLogsDefaultException
     *
     * @return null|string|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                try {
                    $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                    return $decodedBody;
                } catch (\JsonException $jsonException) {
                    throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
                }
            }
            if (stripos(strtolower((string) $contentType), 'application/zip') !== false) {
                return $body;
            }
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\ExportAuditLogsDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\ExportAuditLogsDefaultException(null, $response);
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