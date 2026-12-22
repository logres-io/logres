<?php

namespace Logres\Generated\Endpoint;

class SetFieldWorkerPhoto extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Set or replace a field worker's photo
     *
     * The body is the image itself (JPEG, PNG or WebP; at most FC_FIELD_PHOTO_MAX_BYTES, 10 MiB by default). The platform checks the bytes are an image of that type, applies the orientation, scales it down to a full (512 px) and a thumbnail (128 px) JPEG, and keeps only those: every other byte of the upload, metadata included, is dropped. Answers the worker. 409 PHOTOS_DISABLED_FOR_CLIENT when the client has photos off; 404 PHOTOS_DISABLED when the platform has.
     * @param string $id
     * @param null|string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @param string|null $contentType Content-Type of the request body application/octet-stream|image/jpeg|image/png|image/webp, null for the first one the body matches
     */
    public function __construct(string $id, $requestBody = null, ?string $contentType = null)
    {
        $this->id = $id;
        $this->body = $requestBody;
        $this->requestContentType = $this->chooseRequestContentType($contentType, ['application/octet-stream', 'image/jpeg', 'image/png', 'image/webp']);
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/api/field-workers/{id}/photo');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ((null === $this->requestContentType || 'application/octet-stream' === $this->requestContentType) && (is_string($this->body) or is_resource($this->body) or $this->body instanceof \Psr\Http\Message\StreamInterface)) {
            return $this->getRawBody('application/octet-stream', $serializer);
        }
        if ((null === $this->requestContentType || 'image/jpeg' === $this->requestContentType) && (is_string($this->body) or is_resource($this->body) or $this->body instanceof \Psr\Http\Message\StreamInterface)) {
            return $this->getRawBody('image/jpeg', $serializer);
        }
        if ((null === $this->requestContentType || 'image/png' === $this->requestContentType) && (is_string($this->body) or is_resource($this->body) or $this->body instanceof \Psr\Http\Message\StreamInterface)) {
            return $this->getRawBody('image/png', $serializer);
        }
        if ((null === $this->requestContentType || 'image/webp' === $this->requestContentType) && (is_string($this->body) or is_resource($this->body) or $this->body instanceof \Psr\Http\Message\StreamInterface)) {
            return $this->getRawBody('image/webp', $serializer);
        }
        if (null !== $this->requestContentType && null !== $this->body) {
            throw new \InvalidArgumentException(\sprintf('The request body does not match the schema of its "%s" content type.', $this->requestContentType));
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
     * @throws \Logres\Generated\Exception\SetFieldWorkerPhotoDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\FieldWorkerResponse', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\SetFieldWorkerPhotoDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\SetFieldWorkerPhotoDefaultException(null, $response);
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