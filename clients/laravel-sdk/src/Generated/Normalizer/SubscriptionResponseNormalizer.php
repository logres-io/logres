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
class SubscriptionResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SubscriptionResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SubscriptionResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SubscriptionResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SubscriptionResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('clientScoped', $data) && \is_int($data['clientScoped'])) {
            $data['clientScoped'] = (bool) $data['clientScoped'];
        }
        if (\array_key_exists('dataOnly', $data) && \is_int($data['dataOnly'])) {
            $data['dataOnly'] = (bool) $data['dataOnly'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('applicationCode', $data) && $data['applicationCode'] !== null) {
            $object->applicationCode = $data['applicationCode'];
        }
        elseif (\array_key_exists('applicationCode', $data)) {
            $object->applicationCode = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('clientIdentifier', $data) && $data['clientIdentifier'] !== null) {
            $object->clientIdentifier = $data['clientIdentifier'];
        }
        elseif (\array_key_exists('clientIdentifier', $data)) {
            $object->clientIdentifier = null;
        }
        if (\array_key_exists('clientScoped', $data) && $data['clientScoped'] !== null) {
            $object->clientScoped = $data['clientScoped'];
        }
        elseif (\array_key_exists('clientScoped', $data)) {
            $object->clientScoped = null;
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
        }
        if (\array_key_exists('connectionId', $data) && $data['connectionId'] !== null) {
            $object->connectionId = $data['connectionId'];
        }
        elseif (\array_key_exists('connectionId', $data)) {
            $object->connectionId = null;
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date;
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
        }
        if (\array_key_exists('createdBy', $data) && $data['createdBy'] !== null) {
            $object->createdBy = $data['createdBy'];
        }
        elseif (\array_key_exists('createdBy', $data)) {
            $object->createdBy = null;
        }
        if (\array_key_exists('customConfig', $data) && $data['customConfig'] !== null) {
            $values = [];
            foreach ($data['customConfig'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\ConfigEntryDTO::class, 'json', $context);
            }
            $object->customConfig = $values;
        }
        elseif (\array_key_exists('customConfig', $data)) {
            $object->customConfig = null;
        }
        if (\array_key_exists('dataOnly', $data) && $data['dataOnly'] !== null) {
            $object->dataOnly = $data['dataOnly'];
        }
        elseif (\array_key_exists('dataOnly', $data)) {
            $object->dataOnly = null;
        }
        if (\array_key_exists('delaySeconds', $data) && $data['delaySeconds'] !== null) {
            $object->delaySeconds = $data['delaySeconds'];
        }
        elseif (\array_key_exists('delaySeconds', $data)) {
            $object->delaySeconds = null;
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
        }
        if (\array_key_exists('dispatchPoolCode', $data) && $data['dispatchPoolCode'] !== null) {
            $object->dispatchPoolCode = $data['dispatchPoolCode'];
        }
        elseif (\array_key_exists('dispatchPoolCode', $data)) {
            $object->dispatchPoolCode = null;
        }
        if (\array_key_exists('dispatchPoolId', $data) && $data['dispatchPoolId'] !== null) {
            $object->dispatchPoolId = $data['dispatchPoolId'];
        }
        elseif (\array_key_exists('dispatchPoolId', $data)) {
            $object->dispatchPoolId = null;
        }
        if (\array_key_exists('endpoint', $data) && $data['endpoint'] !== null) {
            $object->endpoint = $data['endpoint'];
        }
        elseif (\array_key_exists('endpoint', $data)) {
            $object->endpoint = null;
        }
        if (\array_key_exists('eventTypes', $data) && $data['eventTypes'] !== null) {
            $values_1 = [];
            foreach ($data['eventTypes'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\EventTypeBindingDTO::class, 'json', $context);
            }
            $object->eventTypes = $values_1;
        }
        elseif (\array_key_exists('eventTypes', $data)) {
            $object->eventTypes = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('maxAgeSeconds', $data) && $data['maxAgeSeconds'] !== null) {
            $object->maxAgeSeconds = $data['maxAgeSeconds'];
        }
        elseif (\array_key_exists('maxAgeSeconds', $data)) {
            $object->maxAgeSeconds = null;
        }
        if (\array_key_exists('maxRetries', $data) && $data['maxRetries'] !== null) {
            $object->maxRetries = $data['maxRetries'];
        }
        elseif (\array_key_exists('maxRetries', $data)) {
            $object->maxRetries = null;
        }
        if (\array_key_exists('mode', $data) && $data['mode'] !== null) {
            $object->mode = $data['mode'];
        }
        elseif (\array_key_exists('mode', $data)) {
            $object->mode = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('queue', $data) && $data['queue'] !== null) {
            $object->queue = $data['queue'];
        }
        elseif (\array_key_exists('queue', $data)) {
            $object->queue = null;
        }
        if (\array_key_exists('sequence', $data) && $data['sequence'] !== null) {
            $object->sequence = $data['sequence'];
        }
        elseif (\array_key_exists('sequence', $data)) {
            $object->sequence = null;
        }
        if (\array_key_exists('serviceAccountId', $data) && $data['serviceAccountId'] !== null) {
            $object->serviceAccountId = $data['serviceAccountId'];
        }
        elseif (\array_key_exists('serviceAccountId', $data)) {
            $object->serviceAccountId = null;
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('timeoutSeconds', $data) && $data['timeoutSeconds'] !== null) {
            $object->timeoutSeconds = $data['timeoutSeconds'];
        }
        elseif (\array_key_exists('timeoutSeconds', $data)) {
            $object->timeoutSeconds = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_1) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_1;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('applicationCode', get_object_vars($data)) && null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('clientIdentifier', get_object_vars($data)) && null !== ($data->clientIdentifier ?? null)) {
            $dataArray['clientIdentifier'] = $data->clientIdentifier;
        }
        if (null !== ($data->clientScoped ?? null)) {
            $dataArray['clientScoped'] = $data->clientScoped;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('connectionId', get_object_vars($data)) && null !== ($data->connectionId ?? null)) {
            $dataArray['connectionId'] = $data->connectionId;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('createdBy', get_object_vars($data)) && null !== ($data->createdBy ?? null)) {
            $dataArray['createdBy'] = $data->createdBy;
        }
        if (null !== ($data->customConfig ?? null)) {
            $values = [];
            foreach ($data->customConfig as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['customConfig'] = $values;
        }
        if (null !== ($data->dataOnly ?? null)) {
            $dataArray['dataOnly'] = $data->dataOnly;
        }
        if (null !== ($data->delaySeconds ?? null)) {
            $dataArray['delaySeconds'] = $data->delaySeconds;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (array_key_exists('dispatchPoolCode', get_object_vars($data)) && null !== ($data->dispatchPoolCode ?? null)) {
            $dataArray['dispatchPoolCode'] = $data->dispatchPoolCode;
        }
        if (array_key_exists('dispatchPoolId', get_object_vars($data)) && null !== ($data->dispatchPoolId ?? null)) {
            $dataArray['dispatchPoolId'] = $data->dispatchPoolId;
        }
        if (null !== ($data->endpoint ?? null)) {
            $dataArray['endpoint'] = $data->endpoint;
        }
        if (null !== ($data->eventTypes ?? null)) {
            $values_1 = [];
            foreach ($data->eventTypes as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['eventTypes'] = $values_1;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->maxAgeSeconds ?? null)) {
            $dataArray['maxAgeSeconds'] = $data->maxAgeSeconds;
        }
        if (null !== ($data->maxRetries ?? null)) {
            $dataArray['maxRetries'] = $data->maxRetries;
        }
        if (null !== ($data->mode ?? null)) {
            $dataArray['mode'] = $data->mode;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('queue', get_object_vars($data)) && null !== ($data->queue ?? null)) {
            $dataArray['queue'] = $data->queue;
        }
        if (null !== ($data->sequence ?? null)) {
            $dataArray['sequence'] = $data->sequence;
        }
        if (array_key_exists('serviceAccountId', get_object_vars($data)) && null !== ($data->serviceAccountId ?? null)) {
            $dataArray['serviceAccountId'] = $data->serviceAccountId;
        }
        if (null !== ($data->source ?? null)) {
            $dataArray['source'] = $data->source;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (null !== ($data->timeoutSeconds ?? null)) {
            $dataArray['timeoutSeconds'] = $data->timeoutSeconds;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SubscriptionResponse::class => false];
    }
}