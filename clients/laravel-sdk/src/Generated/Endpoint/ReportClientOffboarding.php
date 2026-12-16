<?php

namespace Logres\Generated\Endpoint;

class ReportClientOffboarding extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $appCode;
    protected $offboardingId;
    /**
     * @param string $appCode Application code
     * @param string $offboardingId The offboarding's id (cof_...)
     * @param null|\Logres\Generated\Model\ReportOffboardingRequest $requestBody
     */
    public function __construct(string $appCode, string $offboardingId, ?\Logres\Generated\Model\ReportOffboardingRequest $requestBody = null)
    {
        $this->appCode = $appCode;
        $this->offboardingId = $offboardingId;
        $this->body = $requestBody;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{appCode}', '{offboardingId}'], [rawurlencode($this->appCode), rawurlencode($this->offboardingId)], '/api/applications/{appCode}/client-offboardings/{offboardingId}/report');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Logres\Generated\Model\ReportOffboardingRequest) {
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
     * @return null|\Logres\Generated\Model\ReportOffboardingResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Logres\Generated\Model\ReportOffboardingResponse', 'json');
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