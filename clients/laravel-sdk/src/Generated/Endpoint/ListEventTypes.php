<?php

namespace Logres\Generated\Endpoint;

class ListEventTypes extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    /**
     * List event types
     * @param array{
     *    "application"?: string, //Filter by application code
     *    "clientId"?: string, //Filter by client id
     *    "status"?: string, //Filter by status (CURRENT, ARCHIVED)
     *    "subdomain"?: string, //Filter by subdomain
     *    "aggregate"?: string, //Filter by aggregate
     * } $queryParameters
     */
    public function __construct(array $queryParameters = [])
    {
        $this->queryParameters = $queryParameters;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/api/event-types';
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
        $optionsResolver->setDefined(['application', 'clientId', 'status', 'subdomain', 'aggregate']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('application', ['string']);
        $optionsResolver->addAllowedTypes('clientId', ['string']);
        $optionsResolver->addAllowedTypes('status', ['string']);
        $optionsResolver->addAllowedTypes('subdomain', ['string']);
        $optionsResolver->addAllowedTypes('aggregate', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['application' => ['style' => 'form', 'explode' => false], 'clientId' => ['style' => 'form', 'explode' => false], 'status' => ['style' => 'form', 'explode' => false], 'subdomain' => ['style' => 'form', 'explode' => false], 'aggregate' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Logres\Generated\Exception\ListEventTypesDefaultException
     *
     * @return null|\Logres\Generated\Model\EventTypeListResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\EventTypeListResponse', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\ListEventTypesDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\ListEventTypesDefaultException(null, $response);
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