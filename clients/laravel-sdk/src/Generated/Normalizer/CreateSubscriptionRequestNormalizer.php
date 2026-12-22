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
class CreateSubscriptionRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateSubscriptionRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateSubscriptionRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateSubscriptionRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateSubscriptionRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
            unset($data['clientId']);
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
            unset($data['clientId']);
        }
        if (\array_key_exists('clientScoped', $data) && $data['clientScoped'] !== null) {
            $object->clientScoped = $data['clientScoped'];
            unset($data['clientScoped']);
        }
        elseif (\array_key_exists('clientScoped', $data)) {
            $object->clientScoped = null;
            unset($data['clientScoped']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
        }
        if (\array_key_exists('connectionId', $data) && $data['connectionId'] !== null) {
            $object->connectionId = $data['connectionId'];
            unset($data['connectionId']);
        }
        elseif (\array_key_exists('connectionId', $data)) {
            $object->connectionId = null;
            unset($data['connectionId']);
        }
        if (\array_key_exists('customConfig', $data) && $data['customConfig'] !== null) {
            $values = [];
            foreach ($data['customConfig'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\ConfigEntryDTO::class, 'json', $context);
            }
            $object->customConfig = $values;
            unset($data['customConfig']);
        }
        elseif (\array_key_exists('customConfig', $data)) {
            $object->customConfig = null;
            unset($data['customConfig']);
        }
        if (\array_key_exists('dataOnly', $data) && $data['dataOnly'] !== null) {
            $object->dataOnly = $data['dataOnly'];
            unset($data['dataOnly']);
        }
        elseif (\array_key_exists('dataOnly', $data)) {
            $object->dataOnly = null;
            unset($data['dataOnly']);
        }
        if (\array_key_exists('delaySeconds', $data) && $data['delaySeconds'] !== null) {
            $object->delaySeconds = $data['delaySeconds'];
            unset($data['delaySeconds']);
        }
        elseif (\array_key_exists('delaySeconds', $data)) {
            $object->delaySeconds = null;
            unset($data['delaySeconds']);
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
            unset($data['description']);
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
            unset($data['description']);
        }
        if (\array_key_exists('dispatchPoolId', $data) && $data['dispatchPoolId'] !== null) {
            $object->dispatchPoolId = $data['dispatchPoolId'];
            unset($data['dispatchPoolId']);
        }
        elseif (\array_key_exists('dispatchPoolId', $data)) {
            $object->dispatchPoolId = null;
            unset($data['dispatchPoolId']);
        }
        if (\array_key_exists('endpoint', $data) && $data['endpoint'] !== null) {
            $object->endpoint = $data['endpoint'];
            unset($data['endpoint']);
        }
        elseif (\array_key_exists('endpoint', $data)) {
            $object->endpoint = null;
            unset($data['endpoint']);
        }
        if (\array_key_exists('eventTypes', $data) && $data['eventTypes'] !== null) {
            $values_1 = [];
            foreach ($data['eventTypes'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\EventTypeBindingDTO::class, 'json', $context);
            }
            $object->eventTypes = $values_1;
            unset($data['eventTypes']);
        }
        elseif (\array_key_exists('eventTypes', $data)) {
            $object->eventTypes = null;
            unset($data['eventTypes']);
        }
        if (\array_key_exists('maxAgeSeconds', $data) && $data['maxAgeSeconds'] !== null) {
            $object->maxAgeSeconds = $data['maxAgeSeconds'];
            unset($data['maxAgeSeconds']);
        }
        elseif (\array_key_exists('maxAgeSeconds', $data)) {
            $object->maxAgeSeconds = null;
            unset($data['maxAgeSeconds']);
        }
        if (\array_key_exists('maxRetries', $data) && $data['maxRetries'] !== null) {
            $object->maxRetries = $data['maxRetries'];
            unset($data['maxRetries']);
        }
        elseif (\array_key_exists('maxRetries', $data)) {
            $object->maxRetries = null;
            unset($data['maxRetries']);
        }
        if (\array_key_exists('mode', $data) && $data['mode'] !== null) {
            $object->mode = $data['mode'];
            unset($data['mode']);
        }
        elseif (\array_key_exists('mode', $data)) {
            $object->mode = null;
            unset($data['mode']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('queue', $data) && $data['queue'] !== null) {
            $object->queue = $data['queue'];
            unset($data['queue']);
        }
        elseif (\array_key_exists('queue', $data)) {
            $object->queue = null;
            unset($data['queue']);
        }
        if (\array_key_exists('sequence', $data) && $data['sequence'] !== null) {
            $object->sequence = $data['sequence'];
            unset($data['sequence']);
        }
        elseif (\array_key_exists('sequence', $data)) {
            $object->sequence = null;
            unset($data['sequence']);
        }
        if (\array_key_exists('serviceAccountId', $data) && $data['serviceAccountId'] !== null) {
            $object->serviceAccountId = $data['serviceAccountId'];
            unset($data['serviceAccountId']);
        }
        elseif (\array_key_exists('serviceAccountId', $data)) {
            $object->serviceAccountId = null;
            unset($data['serviceAccountId']);
        }
        if (\array_key_exists('timeoutSeconds', $data) && $data['timeoutSeconds'] !== null) {
            $object->timeoutSeconds = $data['timeoutSeconds'];
            unset($data['timeoutSeconds']);
        }
        elseif (\array_key_exists('timeoutSeconds', $data)) {
            $object->timeoutSeconds = null;
            unset($data['timeoutSeconds']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('clientScoped', get_object_vars($data)) && null !== ($data->clientScoped ?? null)) {
            $dataArray['clientScoped'] = $data->clientScoped;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('connectionId', get_object_vars($data)) && null !== ($data->connectionId ?? null)) {
            $dataArray['connectionId'] = $data->connectionId;
        }
        if (array_key_exists('customConfig', get_object_vars($data)) && null !== ($data->customConfig ?? null)) {
            $values = [];
            foreach ($data->customConfig as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['customConfig'] = $values;
        }
        if (array_key_exists('dataOnly', get_object_vars($data)) && null !== ($data->dataOnly ?? null)) {
            $dataArray['dataOnly'] = $data->dataOnly;
        }
        if (array_key_exists('delaySeconds', get_object_vars($data)) && null !== ($data->delaySeconds ?? null)) {
            $dataArray['delaySeconds'] = $data->delaySeconds;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (array_key_exists('dispatchPoolId', get_object_vars($data)) && null !== ($data->dispatchPoolId ?? null)) {
            $dataArray['dispatchPoolId'] = $data->dispatchPoolId;
        }
        if (null !== ($data->endpoint ?? null)) {
            $dataArray['endpoint'] = $data->endpoint;
        }
        if (array_key_exists('eventTypes', get_object_vars($data)) && null !== ($data->eventTypes ?? null)) {
            $values_1 = [];
            foreach ($data->eventTypes as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['eventTypes'] = $values_1;
        }
        if (array_key_exists('maxAgeSeconds', get_object_vars($data)) && null !== ($data->maxAgeSeconds ?? null)) {
            $dataArray['maxAgeSeconds'] = $data->maxAgeSeconds;
        }
        if (array_key_exists('maxRetries', get_object_vars($data)) && null !== ($data->maxRetries ?? null)) {
            $dataArray['maxRetries'] = $data->maxRetries;
        }
        if (array_key_exists('mode', get_object_vars($data)) && null !== ($data->mode ?? null)) {
            $dataArray['mode'] = $data->mode;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('queue', get_object_vars($data)) && null !== ($data->queue ?? null)) {
            $dataArray['queue'] = $data->queue;
        }
        if (array_key_exists('sequence', get_object_vars($data)) && null !== ($data->sequence ?? null)) {
            $dataArray['sequence'] = $data->sequence;
        }
        if (array_key_exists('serviceAccountId', get_object_vars($data)) && null !== ($data->serviceAccountId ?? null)) {
            $dataArray['serviceAccountId'] = $data->serviceAccountId;
        }
        if (array_key_exists('timeoutSeconds', get_object_vars($data)) && null !== ($data->timeoutSeconds ?? null)) {
            $dataArray['timeoutSeconds'] = $data->timeoutSeconds;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CreateSubscriptionRequest::class => false];
    }
}