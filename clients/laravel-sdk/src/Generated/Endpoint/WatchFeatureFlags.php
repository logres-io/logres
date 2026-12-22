<?php

namespace Logres\Generated\Endpoint;

class WatchFeatureFlags extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $appCode;
    protected $accept;
    /**
     * Stream feature-flag revision change notifications (SSE)
     *
     * Server-Sent Events stream emitting `event: rev` frames (`data: {"revision":"..."}`) on connect and whenever the application's revision advances.
     * @param string $appCode Application code
     * @param array $accept Accept content header application/json|text/event-stream
     */
    public function __construct(string $appCode, array $accept = [])
    {
        $this->appCode = $appCode;
        $this->accept = $accept;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{appCode}'], [rawurlencode($this->appCode)], '/api/applications/{appCode}/flags/watch');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, text/event-stream'];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Logres\Generated\Exception\WatchFeatureFlagsDefaultException
     *
     * @return null|string|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'text/event-stream') !== false)) {
            return $body;
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\WatchFeatureFlagsDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\WatchFeatureFlagsDefaultException(null, $response);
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