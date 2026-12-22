<?php

namespace Logres\Generated\Endpoint;

class ListFieldWorkers extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    /**
     * Search a client's field workers
     * @param array{
     *    "clientId"?: string, //Tenant client whose workers to list: a clt_ id or the client's identifier
     *    "q"?: string, //Case-insensitive prefix matched against name and worker code
     *    "appCode"?: string, //Only workers granted this application
     *    "status"?: string, //Only workers in this state
     *    "isTest"?: string, //Only test identities (true) or only real workers (false)
     *    "isShared"?: string, //Only shared device accounts (true) or only individual workers (false)
     *    "linkedPrincipalId"?: string, //Only the worker linked to this platform user
     *    "page"?: int, //0-based page index (default 0)
     *    "pageSize"?: int, //Page size (default 100, max 1000)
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
        return '/api/field-workers';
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
        $optionsResolver->setDefined(['clientId', 'q', 'appCode', 'status', 'isTest', 'isShared', 'linkedPrincipalId', 'page', 'pageSize']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('clientId', ['string']);
        $optionsResolver->addAllowedTypes('q', ['string']);
        $optionsResolver->addAllowedTypes('appCode', ['string']);
        $optionsResolver->addAllowedTypes('status', ['string']);
        $optionsResolver->addAllowedTypes('isTest', ['string']);
        $optionsResolver->addAllowedTypes('isShared', ['string']);
        $optionsResolver->addAllowedTypes('linkedPrincipalId', ['string']);
        $optionsResolver->addAllowedTypes('page', ['int']);
        $optionsResolver->addAllowedTypes('pageSize', ['int']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['clientId' => ['style' => 'form', 'explode' => false], 'q' => ['style' => 'form', 'explode' => false], 'appCode' => ['style' => 'form', 'explode' => false], 'status' => ['style' => 'form', 'explode' => false], 'isTest' => ['style' => 'form', 'explode' => false], 'isShared' => ['style' => 'form', 'explode' => false], 'linkedPrincipalId' => ['style' => 'form', 'explode' => false], 'page' => ['style' => 'form', 'explode' => false], 'pageSize' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Logres\Generated\Exception\ListFieldWorkersDefaultException
     *
     * @return null|\Logres\Generated\Model\FieldWorkerListResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\FieldWorkerListResponse', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\ListFieldWorkersDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\ListFieldWorkersDefaultException(null, $response);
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