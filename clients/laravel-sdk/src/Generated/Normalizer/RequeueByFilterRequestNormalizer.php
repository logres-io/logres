<?php

namespace Logres\Generated\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Logres\Generated\Runtime\Normalizer\CheckArray;
use Logres\Generated\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class RequeueByFilterRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\RequeueByFilterRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\RequeueByFilterRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\RequeueByFilterRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\RequeueByFilterRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('redriveCompleted', $data) && \is_int($data['redriveCompleted'])) {
            $data['redriveCompleted'] = (bool) $data['redriveCompleted'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('aggregates', $data) && $data['aggregates'] !== null) {
            $object->aggregates = $data['aggregates'];
            unset($data['aggregates']);
        }
        elseif (\array_key_exists('aggregates', $data)) {
            $object->aggregates = null;
            unset($data['aggregates']);
        }
        if (\array_key_exists('applications', $data) && $data['applications'] !== null) {
            $object->applications = $data['applications'];
            unset($data['applications']);
        }
        elseif (\array_key_exists('applications', $data)) {
            $object->applications = null;
            unset($data['applications']);
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
            unset($data['clientId']);
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
            unset($data['clientId']);
        }
        if (\array_key_exists('clientIds', $data) && $data['clientIds'] !== null) {
            $object->clientIds = $data['clientIds'];
            unset($data['clientIds']);
        }
        elseif (\array_key_exists('clientIds', $data)) {
            $object->clientIds = null;
            unset($data['clientIds']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
        }
        if (\array_key_exists('codes', $data) && $data['codes'] !== null) {
            $object->codes = $data['codes'];
            unset($data['codes']);
        }
        elseif (\array_key_exists('codes', $data)) {
            $object->codes = null;
            unset($data['codes']);
        }
        if (\array_key_exists('confirmCount', $data) && $data['confirmCount'] !== null) {
            $object->confirmCount = $data['confirmCount'];
            unset($data['confirmCount']);
        }
        elseif (\array_key_exists('confirmCount', $data)) {
            $object->confirmCount = null;
            unset($data['confirmCount']);
        }
        if (\array_key_exists('confirmRedriveCompleted', $data) && $data['confirmRedriveCompleted'] !== null) {
            $object->confirmRedriveCompleted = $data['confirmRedriveCompleted'];
            unset($data['confirmRedriveCompleted']);
        }
        elseif (\array_key_exists('confirmRedriveCompleted', $data)) {
            $object->confirmRedriveCompleted = null;
            unset($data['confirmRedriveCompleted']);
        }
        if (\array_key_exists('connectionCode', $data) && $data['connectionCode'] !== null) {
            $object->connectionCode = $data['connectionCode'];
            unset($data['connectionCode']);
        }
        elseif (\array_key_exists('connectionCode', $data)) {
            $object->connectionCode = null;
            unset($data['connectionCode']);
        }
        if (\array_key_exists('connectionId', $data) && $data['connectionId'] !== null) {
            $object->connectionId = $data['connectionId'];
            unset($data['connectionId']);
        }
        elseif (\array_key_exists('connectionId', $data)) {
            $object->connectionId = null;
            unset($data['connectionId']);
        }
        if (\array_key_exists('dispatchPoolId', $data) && $data['dispatchPoolId'] !== null) {
            $object->dispatchPoolId = $data['dispatchPoolId'];
            unset($data['dispatchPoolId']);
        }
        elseif (\array_key_exists('dispatchPoolId', $data)) {
            $object->dispatchPoolId = null;
            unset($data['dispatchPoolId']);
        }
        if (\array_key_exists('eventType', $data) && $data['eventType'] !== null) {
            $object->eventType = $data['eventType'];
            unset($data['eventType']);
        }
        elseif (\array_key_exists('eventType', $data)) {
            $object->eventType = null;
            unset($data['eventType']);
        }
        if (\array_key_exists('eventTypes', $data) && $data['eventTypes'] !== null) {
            $object->eventTypes = $data['eventTypes'];
            unset($data['eventTypes']);
        }
        elseif (\array_key_exists('eventTypes', $data)) {
            $object->eventTypes = null;
            unset($data['eventTypes']);
        }
        if (\array_key_exists('limit', $data) && $data['limit'] !== null) {
            $object->limit = $data['limit'];
            unset($data['limit']);
        }
        elseif (\array_key_exists('limit', $data)) {
            $object->limit = null;
            unset($data['limit']);
        }
        if (\array_key_exists('messageGroup', $data) && $data['messageGroup'] !== null) {
            $object->messageGroup = $data['messageGroup'];
            unset($data['messageGroup']);
        }
        elseif (\array_key_exists('messageGroup', $data)) {
            $object->messageGroup = null;
            unset($data['messageGroup']);
        }
        if (\array_key_exists('redriveCompleted', $data) && $data['redriveCompleted'] !== null) {
            $object->redriveCompleted = $data['redriveCompleted'];
            unset($data['redriveCompleted']);
        }
        elseif (\array_key_exists('redriveCompleted', $data)) {
            $object->redriveCompleted = null;
            unset($data['redriveCompleted']);
        }
        if (\array_key_exists('since', $data) && $data['since'] !== null) {
            $object->since = $data['since'];
            unset($data['since']);
        }
        elseif (\array_key_exists('since', $data)) {
            $object->since = null;
            unset($data['since']);
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
            unset($data['source']);
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
            unset($data['source']);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
            unset($data['status']);
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
            unset($data['status']);
        }
        if (\array_key_exists('statuses', $data) && $data['statuses'] !== null) {
            $object->statuses = $data['statuses'];
            unset($data['statuses']);
        }
        elseif (\array_key_exists('statuses', $data)) {
            $object->statuses = null;
            unset($data['statuses']);
        }
        if (\array_key_exists('subdomains', $data) && $data['subdomains'] !== null) {
            $object->subdomains = $data['subdomains'];
            unset($data['subdomains']);
        }
        elseif (\array_key_exists('subdomains', $data)) {
            $object->subdomains = null;
            unset($data['subdomains']);
        }
        if (\array_key_exists('subscriptionCode', $data) && $data['subscriptionCode'] !== null) {
            $object->subscriptionCode = $data['subscriptionCode'];
            unset($data['subscriptionCode']);
        }
        elseif (\array_key_exists('subscriptionCode', $data)) {
            $object->subscriptionCode = null;
            unset($data['subscriptionCode']);
        }
        if (\array_key_exists('subscriptionId', $data) && $data['subscriptionId'] !== null) {
            $object->subscriptionId = $data['subscriptionId'];
            unset($data['subscriptionId']);
        }
        elseif (\array_key_exists('subscriptionId', $data)) {
            $object->subscriptionId = null;
            unset($data['subscriptionId']);
        }
        if (\array_key_exists('subscriptionIds', $data) && $data['subscriptionIds'] !== null) {
            $object->subscriptionIds = $data['subscriptionIds'];
            unset($data['subscriptionIds']);
        }
        elseif (\array_key_exists('subscriptionIds', $data)) {
            $object->subscriptionIds = null;
            unset($data['subscriptionIds']);
        }
        if (\array_key_exists('subscriptionName', $data) && $data['subscriptionName'] !== null) {
            $object->subscriptionName = $data['subscriptionName'];
            unset($data['subscriptionName']);
        }
        elseif (\array_key_exists('subscriptionName', $data)) {
            $object->subscriptionName = null;
            unset($data['subscriptionName']);
        }
        if (\array_key_exists('until', $data) && $data['until'] !== null) {
            $object->until = $data['until'];
            unset($data['until']);
        }
        elseif (\array_key_exists('until', $data)) {
            $object->until = null;
            unset($data['until']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('aggregates', get_object_vars($data)) && null !== ($data->aggregates ?? null)) {
            $dataArray['aggregates'] = $data->aggregates;
        }
        if (array_key_exists('applications', get_object_vars($data)) && null !== ($data->applications ?? null)) {
            $dataArray['applications'] = $data->applications;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('clientIds', get_object_vars($data)) && null !== ($data->clientIds ?? null)) {
            $dataArray['clientIds'] = $data->clientIds;
        }
        if (array_key_exists('code', get_object_vars($data)) && null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('codes', get_object_vars($data)) && null !== ($data->codes ?? null)) {
            $dataArray['codes'] = $data->codes;
        }
        if (null !== ($data->confirmCount ?? null)) {
            $dataArray['confirmCount'] = $data->confirmCount;
        }
        if (array_key_exists('confirmRedriveCompleted', get_object_vars($data)) && null !== ($data->confirmRedriveCompleted ?? null)) {
            $dataArray['confirmRedriveCompleted'] = $data->confirmRedriveCompleted;
        }
        if (array_key_exists('connectionCode', get_object_vars($data)) && null !== ($data->connectionCode ?? null)) {
            $dataArray['connectionCode'] = $data->connectionCode;
        }
        if (array_key_exists('connectionId', get_object_vars($data)) && null !== ($data->connectionId ?? null)) {
            $dataArray['connectionId'] = $data->connectionId;
        }
        if (array_key_exists('dispatchPoolId', get_object_vars($data)) && null !== ($data->dispatchPoolId ?? null)) {
            $dataArray['dispatchPoolId'] = $data->dispatchPoolId;
        }
        if (array_key_exists('eventType', get_object_vars($data)) && null !== ($data->eventType ?? null)) {
            $dataArray['eventType'] = $data->eventType;
        }
        if (array_key_exists('eventTypes', get_object_vars($data)) && null !== ($data->eventTypes ?? null)) {
            $dataArray['eventTypes'] = $data->eventTypes;
        }
        if (array_key_exists('limit', get_object_vars($data)) && null !== ($data->limit ?? null)) {
            $dataArray['limit'] = $data->limit;
        }
        if (array_key_exists('messageGroup', get_object_vars($data)) && null !== ($data->messageGroup ?? null)) {
            $dataArray['messageGroup'] = $data->messageGroup;
        }
        if (array_key_exists('redriveCompleted', get_object_vars($data)) && null !== ($data->redriveCompleted ?? null)) {
            $dataArray['redriveCompleted'] = $data->redriveCompleted;
        }
        if (array_key_exists('since', get_object_vars($data)) && null !== ($data->since ?? null)) {
            $dataArray['since'] = $data->since;
        }
        if (array_key_exists('source', get_object_vars($data)) && null !== ($data->source ?? null)) {
            $dataArray['source'] = $data->source;
        }
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (array_key_exists('statuses', get_object_vars($data)) && null !== ($data->statuses ?? null)) {
            $dataArray['statuses'] = $data->statuses;
        }
        if (array_key_exists('subdomains', get_object_vars($data)) && null !== ($data->subdomains ?? null)) {
            $dataArray['subdomains'] = $data->subdomains;
        }
        if (array_key_exists('subscriptionCode', get_object_vars($data)) && null !== ($data->subscriptionCode ?? null)) {
            $dataArray['subscriptionCode'] = $data->subscriptionCode;
        }
        if (array_key_exists('subscriptionId', get_object_vars($data)) && null !== ($data->subscriptionId ?? null)) {
            $dataArray['subscriptionId'] = $data->subscriptionId;
        }
        if (array_key_exists('subscriptionIds', get_object_vars($data)) && null !== ($data->subscriptionIds ?? null)) {
            $dataArray['subscriptionIds'] = $data->subscriptionIds;
        }
        if (array_key_exists('subscriptionName', get_object_vars($data)) && null !== ($data->subscriptionName ?? null)) {
            $dataArray['subscriptionName'] = $data->subscriptionName;
        }
        if (array_key_exists('until', get_object_vars($data)) && null !== ($data->until ?? null)) {
            $dataArray['until'] = $data->until;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\RequeueByFilterRequest::class => false];
    }
}