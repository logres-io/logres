<?php

namespace Logres\Generated\Endpoint;

class GetFunctionRunnerDesired extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    /**
     * A function pool's desired state (long-poll; function-runner role only)
     * @param array{
     *    "pool": string, //The runner pool to fetch desired state for
     *    "wait"?: int, //Seconds to hold the request open for a change, capped at control.MaxWait
     *    "runtimes"?: string, //Comma-separated runtimes the runner can run (for example wasm,js). Only versions of these runtimes are returned. Absent means wasm,js.
     * } $queryParameters
     * @param array{
     *    "If-None-Match"?: string,
     * } $headerParameters
     */
    public function __construct(array $queryParameters, array $headerParameters = [])
    {
        $this->queryParameters = $queryParameters;
        $this->headerParameters = $headerParameters;
    }
    use \Logres\Generated\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/control/functions/desired';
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
        $optionsResolver->setDefined(['pool', 'wait', 'runtimes']);
        $optionsResolver->setRequired(['pool']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('pool', ['string']);
        $optionsResolver->addAllowedTypes('wait', ['int']);
        $optionsResolver->addAllowedTypes('runtimes', ['string']);
        return $optionsResolver;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['If-None-Match']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('If-None-Match', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['pool' => ['style' => 'form', 'explode' => false], 'wait' => ['style' => 'form', 'explode' => false], 'runtimes' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Logres\Generated\Exception\GetFunctionRunnerDesiredDefaultException
     *
     * @return null|\Logres\Generated\Model\Desired|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\Desired', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\GetFunctionRunnerDesiredDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\GetFunctionRunnerDesiredDefaultException(null, $response);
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