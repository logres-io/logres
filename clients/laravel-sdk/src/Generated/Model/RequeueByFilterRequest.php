<?php

namespace Logres\Generated\Model;

use Logres\Generated\Runtime\AdditionalAndPatternProperties;
use Logres\Generated\Runtime\AdditionalPropertiesInterface;
class RequeueByFilterRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A URL to the JSON Schema for this object.
     *
     * @var string|null
     */
    public ?string $dollarSchema;
    /**
     * CSV of aggregates
     *
     * @var string|null
     */
    public ?string $aggregates;
    /**
     * CSV of application codes
     *
     * @var string|null
     */
    public ?string $applications;
    /**
     * @var string|null
     */
    public ?string $clientId;
    /**
     * CSV of client ids
     *
     * @var string|null
     */
    public ?string $clientIds;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * CSV of codes
     *
     * @var string|null
     */
    public ?string $codes;
    /**
     * The eligibleCount the caller was shown (redriveEligibleCount when redriveCompleted). If more jobs would be reset now, nothing is reset and the response is 409 FILTER_MATCH_CHANGED.
     *
     * @var int|null
     */
    public ?int $confirmCount;
    /**
     * The literal REDRIVE, confirming redriveCompleted.
     *
     * @var string|null
     */
    public ?string $confirmRedriveCompleted;
    /**
     * Connection code, exact; a trailing * makes it a prefix. Resolved to connection ids first (400 TOO_MANY_MATCHES past 50); a code that matches nothing lists no jobs.
     *
     * @var string|null
     */
    public ?string $connectionCode;
    /**
     * Jobs delivered through this connection: the jobs of its subscriptions and the jobs that name the connection themselves (function dispatch).
     *
     * @var string|null
     */
    public ?string $connectionId;
    /**
     * @var string|null
     */
    public ?string $dispatchPoolId;
    /**
     * Exact event type. A job's code is its event type for a job raised by an event (and the caller's own job code for an SDK or function-dispatched job), so this filters the same column as code, by an index that also orders by createdAt. Combines with eventTypes and codes (all must hold).
     *
     * @var string|null
     */
    public ?string $eventType;
    /**
     * CSV of event types (at most 10; more is 400 TOO_MANY_EVENT_TYPES)
     *
     * @var string|null
     */
    public ?string $eventTypes;
    /**
     * Most jobs to reset in this request (default and maximum 10000)
     *
     * @var int|null
     */
    public ?int $limit;
    /**
     * Message group, exact; a trailing * makes it a prefix. A bare exact event group also matches its per-subscription fan-out form (<group>:<subscriptionId>) across subscriptions.
     *
     * @var string|null
     */
    public ?string $messageGroup;
    /**
     * Also re-deliver the COMPLETED jobs the filter matches. Needs confirmRedriveCompleted=REDRIVE and the dispatch-job:redrive-completed permission (403 without it). Without both fields COMPLETED jobs are skipped and counted in skippedCompleted.
     *
     * @var bool|null
     */
    public ?bool $redriveCompleted;
    /**
     * RFC3339 timestamp
     *
     * @var string|null
     */
    public ?string $since;
    /**
     * Free-text source filter
     *
     * @var string|null
     */
    public ?string $source;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * CSV of statuses
     *
     * @var string|null
     */
    public ?string $statuses;
    /**
     * CSV of subdomains
     *
     * @var string|null
     */
    public ?string $subdomains;
    /**
     * Subscription code, exact; a trailing * makes it a prefix. Resolved to subscription ids first (400 TOO_MANY_MATCHES past 200); a code that matches nothing lists no jobs.
     *
     * @var string|null
     */
    public ?string $subscriptionCode;
    /**
     * @var string|null
     */
    public ?string $subscriptionId;
    /**
     * CSV of subscription ids (at most 50; more is 400 TOO_MANY_SUBSCRIPTION_IDS). Combines with subscriptionId.
     *
     * @var string|null
     */
    public ?string $subscriptionIds;
    /**
     * Subscription name, exact and case-insensitive; a trailing * makes it a prefix. Resolved like subscriptionCode.
     *
     * @var string|null
     */
    public ?string $subscriptionName;
    /**
     * RFC3339 timestamp
     *
     * @var string|null
     */
    public ?string $until;
    public function definedProperties(): array
    {
        return ['dollarSchema' => '$schema', 'aggregates' => 'aggregates', 'applications' => 'applications', 'clientId' => 'clientId', 'clientIds' => 'clientIds', 'code' => 'code', 'codes' => 'codes', 'confirmCount' => 'confirmCount', 'confirmRedriveCompleted' => 'confirmRedriveCompleted', 'connectionCode' => 'connectionCode', 'connectionId' => 'connectionId', 'dispatchPoolId' => 'dispatchPoolId', 'eventType' => 'eventType', 'eventTypes' => 'eventTypes', 'limit' => 'limit', 'messageGroup' => 'messageGroup', 'redriveCompleted' => 'redriveCompleted', 'since' => 'since', 'source' => 'source', 'status' => 'status', 'statuses' => 'statuses', 'subdomains' => 'subdomains', 'subscriptionCode' => 'subscriptionCode', 'subscriptionId' => 'subscriptionId', 'subscriptionIds' => 'subscriptionIds', 'subscriptionName' => 'subscriptionName', 'until' => 'until'];
    }
    public function isInitialized($property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string|null
     */
    public function getDollarSchema(): ?string
    {
        return $this->dollarSchema ?? null;
    }
    /**
     * @param string|null $dollarSchema
     */
    public function setDollarSchema(?string $dollarSchema): self
    {
        $this->dollarSchema = $dollarSchema;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getAggregates(): ?string
    {
        return $this->aggregates ?? null;
    }
    /**
     * @param string|null $aggregates
     */
    public function setAggregates(?string $aggregates): self
    {
        $this->aggregates = $aggregates;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getApplications(): ?string
    {
        return $this->applications ?? null;
    }
    /**
     * @param string|null $applications
     */
    public function setApplications(?string $applications): self
    {
        $this->applications = $applications;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->clientId ?? null;
    }
    /**
     * @param string|null $clientId
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getClientIds(): ?string
    {
        return $this->clientIds ?? null;
    }
    /**
     * @param string|null $clientIds
     */
    public function setClientIds(?string $clientIds): self
    {
        $this->clientIds = $clientIds;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * @param string|null $code
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getCodes(): ?string
    {
        return $this->codes ?? null;
    }
    /**
     * @param string|null $codes
     */
    public function setCodes(?string $codes): self
    {
        $this->codes = $codes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getConfirmCount(): ?int
    {
        return $this->confirmCount ?? null;
    }
    /**
     * @param int|null $confirmCount
     */
    public function setConfirmCount(?int $confirmCount): self
    {
        $this->confirmCount = $confirmCount;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getConfirmRedriveCompleted(): ?string
    {
        return $this->confirmRedriveCompleted ?? null;
    }
    /**
     * @param string|null $confirmRedriveCompleted
     */
    public function setConfirmRedriveCompleted(?string $confirmRedriveCompleted): self
    {
        $this->confirmRedriveCompleted = $confirmRedriveCompleted;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getConnectionCode(): ?string
    {
        return $this->connectionCode ?? null;
    }
    /**
     * @param string|null $connectionCode
     */
    public function setConnectionCode(?string $connectionCode): self
    {
        $this->connectionCode = $connectionCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getConnectionId(): ?string
    {
        return $this->connectionId ?? null;
    }
    /**
     * @param string|null $connectionId
     */
    public function setConnectionId(?string $connectionId): self
    {
        $this->connectionId = $connectionId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getDispatchPoolId(): ?string
    {
        return $this->dispatchPoolId ?? null;
    }
    /**
     * @param string|null $dispatchPoolId
     */
    public function setDispatchPoolId(?string $dispatchPoolId): self
    {
        $this->dispatchPoolId = $dispatchPoolId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEventType(): ?string
    {
        return $this->eventType ?? null;
    }
    /**
     * @param string|null $eventType
     */
    public function setEventType(?string $eventType): self
    {
        $this->eventType = $eventType;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getEventTypes(): ?string
    {
        return $this->eventTypes ?? null;
    }
    /**
     * @param string|null $eventTypes
     */
    public function setEventTypes(?string $eventTypes): self
    {
        $this->eventTypes = $eventTypes;

        return $this;
    }
    /**
     * @return int|null
     */
    public function getLimit(): ?int
    {
        return $this->limit ?? null;
    }
    /**
     * @param int|null $limit
     */
    public function setLimit(?int $limit): self
    {
        $this->limit = $limit;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getMessageGroup(): ?string
    {
        return $this->messageGroup ?? null;
    }
    /**
     * @param string|null $messageGroup
     */
    public function setMessageGroup(?string $messageGroup): self
    {
        $this->messageGroup = $messageGroup;

        return $this;
    }
    /**
     * @return bool|null
     */
    public function getRedriveCompleted(): ?bool
    {
        return $this->redriveCompleted ?? null;
    }
    /**
     * @param bool|null $redriveCompleted
     */
    public function setRedriveCompleted(?bool $redriveCompleted): self
    {
        $this->redriveCompleted = $redriveCompleted;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSince(): ?string
    {
        return $this->since ?? null;
    }
    /**
     * @param string|null $since
     */
    public function setSince(?string $since): self
    {
        $this->since = $since;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source ?? null;
    }
    /**
     * @param string|null $source
     */
    public function setSource(?string $source): self
    {
        $this->source = $source;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status ?? null;
    }
    /**
     * @param string|null $status
     */
    public function setStatus(?string $status): self
    {
        $this->status = $status;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getStatuses(): ?string
    {
        return $this->statuses ?? null;
    }
    /**
     * @param string|null $statuses
     */
    public function setStatuses(?string $statuses): self
    {
        $this->statuses = $statuses;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubdomains(): ?string
    {
        return $this->subdomains ?? null;
    }
    /**
     * @param string|null $subdomains
     */
    public function setSubdomains(?string $subdomains): self
    {
        $this->subdomains = $subdomains;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubscriptionCode(): ?string
    {
        return $this->subscriptionCode ?? null;
    }
    /**
     * @param string|null $subscriptionCode
     */
    public function setSubscriptionCode(?string $subscriptionCode): self
    {
        $this->subscriptionCode = $subscriptionCode;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubscriptionId(): ?string
    {
        return $this->subscriptionId ?? null;
    }
    /**
     * @param string|null $subscriptionId
     */
    public function setSubscriptionId(?string $subscriptionId): self
    {
        $this->subscriptionId = $subscriptionId;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubscriptionIds(): ?string
    {
        return $this->subscriptionIds ?? null;
    }
    /**
     * @param string|null $subscriptionIds
     */
    public function setSubscriptionIds(?string $subscriptionIds): self
    {
        $this->subscriptionIds = $subscriptionIds;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getSubscriptionName(): ?string
    {
        return $this->subscriptionName ?? null;
    }
    /**
     * @param string|null $subscriptionName
     */
    public function setSubscriptionName(?string $subscriptionName): self
    {
        $this->subscriptionName = $subscriptionName;

        return $this;
    }
    /**
     * @return string|null
     */
    public function getUntil(): ?string
    {
        return $this->until ?? null;
    }
    /**
     * @param string|null $until
     */
    public function setUntil(?string $until): self
    {
        $this->until = $until;

        return $this;
    }
}