<?php

namespace Logres\Generated\Endpoint;

class GetUsageStatementCsv extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $clientId;
    protected $period;
    protected $accept;
    /**
     * Get a client's usage statement of a month as CSV
     * @param string $clientId The client's id or identifier
     * @param string $period YYYY-MM
     * @param array $accept Accept content header application/json|text/csv
     */
    public function __construct(string $clientId, string $period, array $accept = [])
    {
        $this->clientId = $clientId;
        $this->period = $period;
        $this->accept = $accept;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{clientId}', '{period}'], [rawurlencode($this->clientId), rawurlencode($this->period)], '/api/usage/statements/{clientId}/{period}/csv');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, text/csv'];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Logres\Generated\Exception\GetUsageStatementCsvDefaultException
     *
     * @return null|string|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'text/csv') !== false)) {
            return $body;
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\GetUsageStatementCsvDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\GetUsageStatementCsvDefaultException(null, $response);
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