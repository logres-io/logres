<?php

namespace Logres\Generated\Endpoint;

class PutAppBinaryFile extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $applicationCode;
    protected $sha256;
    /**
     * Upload one binary (an APK) by its SHA-256
     *
     * The body is streamed to disk, its SHA-256 checked against the address, and the file parsed: it must be a well-formed APK signed with APK Signature Scheme v2 or v3. What it says about itself (package, version, runtime version, signing certificate) is recorded and is what a publish uses. Idempotent.
     * @param string $applicationCode
     * @param string $sha256 Lower-case hex SHA-256 of the body
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     */
    public function __construct(string $applicationCode, string $sha256, $requestBody = null)
    {
        $this->applicationCode = $applicationCode;
        $this->sha256 = $sha256;
        $this->body = $requestBody;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{applicationCode}', '{sha256}'], [rawurlencode($this->applicationCode), rawurlencode($this->sha256)], '/api/app-updates/binary-files/{applicationCode}/{sha256}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if (is_string($this->body) or is_resource($this->body) or $this->body instanceof \Psr\Http\Message\StreamInterface) {
            return $this->getRawBody('application/octet-stream', $serializer);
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
     * @throws \Logres\Generated\Exception\PutAppBinaryFileDefaultException
     *
     * @return null|\Logres\Generated\Model\AppBinaryFileResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\AppBinaryFileResponse', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\PutAppBinaryFileDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\PutAppBinaryFileDefaultException(null, $response);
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