<?php

namespace Logres\Generated\Endpoint;

class ListFeatureFlags extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    /**
     * @param array{
     *    "applicationCode"?: string, //Filter by application code
     *    "lifecycle"?: string, //Filter by lifecycle (RELEASE, EXPERIMENT, KILL_SWITCH, PERMANENT)
     *    "inCode"?: string, //Filter by in-code status (true or false)
     *    "pastReview"?: bool, //When true, return only flags past their reviewAfter date
     *    "killed"?: string, //Filter by kill switch state (true or false)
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
        return '/api/feature-flags';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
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
        $optionsResolver->setDefined(['applicationCode', 'lifecycle', 'inCode', 'pastReview', 'killed']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('applicationCode', ['string']);
        $optionsResolver->addAllowedTypes('lifecycle', ['string']);
        $optionsResolver->addAllowedTypes('inCode', ['string']);
        $optionsResolver->addAllowedTypes('pastReview', ['bool']);
        $optionsResolver->addAllowedTypes('killed', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['applicationCode' => ['style' => 'form', 'explode' => false], 'lifecycle' => ['style' => 'form', 'explode' => false], 'inCode' => ['style' => 'form', 'explode' => false], 'pastReview' => ['style' => 'form', 'explode' => false], 'killed' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     *
     * @return null|\Logres\Generated\Model\FlagListResponse|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Logres\Generated\Model\FlagListResponse', 'json');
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