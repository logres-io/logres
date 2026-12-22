<?php

namespace Logres\Generated\Endpoint;

class ListDispatchJobsRawAlias extends \Logres\Generated\Runtime\Client\BaseEndpoint implements \Logres\Generated\Runtime\Client\Endpoint
{
    /**
     * List dispatch jobs raw (SDK alias of /list-raw)
     * @param array{
     *    "status"?: string,
     *    "clientId"?: string,
     *    "dispatchPoolId"?: string,
     *    "subscriptionId"?: string,
     *    "code"?: string,
     *    "since"?: string, //RFC3339 timestamp
     *    "until"?: string, //RFC3339 timestamp
     *    "messageGroup"?: string, //Message group, exact; a trailing * makes it a prefix. A bare exact event group also matches its per-subscription fan-out form (<group>:<subscriptionId>) across subscriptions.
     *    "clientIds"?: string, //CSV of client ids
     *    "statuses"?: string, //CSV of statuses
     *    "applications"?: string, //CSV of application codes
     *    "subdomains"?: string, //CSV of subdomains
     *    "aggregates"?: string, //CSV of aggregates
     *    "codes"?: string, //CSV of codes
     *    "source"?: string, //Free-text source filter
     *    "eventType"?: string, //Exact event type. A job's code is its event type for a job raised by an event (and the caller's own job code for an SDK or function-dispatched job), so this filters the same column as code, by an index that also orders by createdAt. Combines with eventTypes and codes (all must hold).
     *    "eventTypes"?: string, //CSV of event types (at most 10; more is 400 TOO_MANY_EVENT_TYPES)
     *    "subscriptionIds"?: string, //CSV of subscription ids (at most 50; more is 400 TOO_MANY_SUBSCRIPTION_IDS). Combines with subscriptionId.
     *    "subscriptionCode"?: string, //Subscription code, exact; a trailing * makes it a prefix. Resolved to subscription ids first (400 TOO_MANY_MATCHES past 200); a code that matches nothing lists no jobs.
     *    "subscriptionName"?: string, //Subscription name, exact and case-insensitive; a trailing * makes it a prefix. Resolved like subscriptionCode.
     *    "connectionId"?: string, //Jobs delivered through this connection: the jobs of its subscriptions and the jobs that name the connection themselves (function dispatch).
     *    "connectionCode"?: string, //Connection code, exact; a trailing * makes it a prefix. Resolved to connection ids first (400 TOO_MANY_MATCHES past 50); a code that matches nothing lists no jobs.
     *    "limit"?: int,
     *    "offset"?: int,
     *    "size"?: int, //Max rows (default 50, max 1000)
     *    "sort"?: string, //createdAt.asc | createdAt.desc (default)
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
        return '/api/dispatch-jobs/raw';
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
        $optionsResolver->setDefined(['status', 'clientId', 'dispatchPoolId', 'subscriptionId', 'code', 'since', 'until', 'messageGroup', 'clientIds', 'statuses', 'applications', 'subdomains', 'aggregates', 'codes', 'source', 'eventType', 'eventTypes', 'subscriptionIds', 'subscriptionCode', 'subscriptionName', 'connectionId', 'connectionCode', 'limit', 'offset', 'size', 'sort']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('status', ['string']);
        $optionsResolver->addAllowedTypes('clientId', ['string']);
        $optionsResolver->addAllowedTypes('dispatchPoolId', ['string']);
        $optionsResolver->addAllowedTypes('subscriptionId', ['string']);
        $optionsResolver->addAllowedTypes('code', ['string']);
        $optionsResolver->addAllowedTypes('since', ['string']);
        $optionsResolver->addAllowedTypes('until', ['string']);
        $optionsResolver->addAllowedTypes('messageGroup', ['string']);
        $optionsResolver->addAllowedTypes('clientIds', ['string']);
        $optionsResolver->addAllowedTypes('statuses', ['string']);
        $optionsResolver->addAllowedTypes('applications', ['string']);
        $optionsResolver->addAllowedTypes('subdomains', ['string']);
        $optionsResolver->addAllowedTypes('aggregates', ['string']);
        $optionsResolver->addAllowedTypes('codes', ['string']);
        $optionsResolver->addAllowedTypes('source', ['string']);
        $optionsResolver->addAllowedTypes('eventType', ['string']);
        $optionsResolver->addAllowedTypes('eventTypes', ['string']);
        $optionsResolver->addAllowedTypes('subscriptionIds', ['string']);
        $optionsResolver->addAllowedTypes('subscriptionCode', ['string']);
        $optionsResolver->addAllowedTypes('subscriptionName', ['string']);
        $optionsResolver->addAllowedTypes('connectionId', ['string']);
        $optionsResolver->addAllowedTypes('connectionCode', ['string']);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        $optionsResolver->addAllowedTypes('offset', ['int']);
        $optionsResolver->addAllowedTypes('size', ['int']);
        $optionsResolver->addAllowedTypes('sort', ['string']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['status' => ['style' => 'form', 'explode' => false], 'clientId' => ['style' => 'form', 'explode' => false], 'dispatchPoolId' => ['style' => 'form', 'explode' => false], 'subscriptionId' => ['style' => 'form', 'explode' => false], 'code' => ['style' => 'form', 'explode' => false], 'since' => ['style' => 'form', 'explode' => false], 'until' => ['style' => 'form', 'explode' => false], 'messageGroup' => ['style' => 'form', 'explode' => false], 'clientIds' => ['style' => 'form', 'explode' => false], 'statuses' => ['style' => 'form', 'explode' => false], 'applications' => ['style' => 'form', 'explode' => false], 'subdomains' => ['style' => 'form', 'explode' => false], 'aggregates' => ['style' => 'form', 'explode' => false], 'codes' => ['style' => 'form', 'explode' => false], 'source' => ['style' => 'form', 'explode' => false], 'eventType' => ['style' => 'form', 'explode' => false], 'eventTypes' => ['style' => 'form', 'explode' => false], 'subscriptionIds' => ['style' => 'form', 'explode' => false], 'subscriptionCode' => ['style' => 'form', 'explode' => false], 'subscriptionName' => ['style' => 'form', 'explode' => false], 'connectionId' => ['style' => 'form', 'explode' => false], 'connectionCode' => ['style' => 'form', 'explode' => false], 'limit' => ['style' => 'form', 'explode' => false], 'offset' => ['style' => 'form', 'explode' => false], 'size' => ['style' => 'form', 'explode' => false], 'sort' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Logres\Generated\Exception\ListDispatchJobsRawAliasDefaultException
     *
     * @return null|\Logres\Generated\Model\DispatchJobRead[]|\Logres\Generated\Model\ErrorModel
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeListResponse($serializer, $body, 'Logres\Generated\Model\DispatchJobRead[]', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Logres\Generated\Exception\ListDispatchJobsRawAliasDefaultException($this->deserializeResponse($serializer, $body, 'Logres\Generated\Model\ErrorModel', 'json'), $response);
            }
            throw new \Logres\Generated\Exception\ListDispatchJobsRawAliasDefaultException(null, $response);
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