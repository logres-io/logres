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
class SyncSubscriptionInputRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SyncSubscriptionInputRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SyncSubscriptionInputRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SyncSubscriptionInputRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SyncSubscriptionInputRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('dataOnly', $data) && \is_int($data['dataOnly'])) {
            $data['dataOnly'] = (bool) $data['dataOnly'];
        }
        if (\array_key_exists('sharedConnection', $data) && \is_int($data['sharedConnection'])) {
            $data['sharedConnection'] = (bool) $data['sharedConnection'];
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
        }
        if (\array_key_exists('connectionCode', $data) && $data['connectionCode'] !== null) {
            $object->connectionCode = $data['connectionCode'];
        }
        elseif (\array_key_exists('connectionCode', $data)) {
            $object->connectionCode = null;
        }
        if (\array_key_exists('connectionId', $data) && $data['connectionId'] !== null) {
            $object->connectionId = $data['connectionId'];
        }
        elseif (\array_key_exists('connectionId', $data)) {
            $object->connectionId = null;
        }
        if (\array_key_exists('dataOnly', $data) && $data['dataOnly'] !== null) {
            $object->dataOnly = $data['dataOnly'];
        }
        elseif (\array_key_exists('dataOnly', $data)) {
            $object->dataOnly = null;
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
        if (\array_key_exists('eventTypes', $data) && $data['eventTypes'] !== null) {
            $values = [];
            foreach ($data['eventTypes'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\SyncSubscriptionEventTypeRequest::class, 'json', $context);
            }
            $object->eventTypes = $values;
        }
        elseif (\array_key_exists('eventTypes', $data)) {
            $object->eventTypes = null;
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
        if (\array_key_exists('sharedConnection', $data) && $data['sharedConnection'] !== null) {
            $object->sharedConnection = $data['sharedConnection'];
        }
        elseif (\array_key_exists('sharedConnection', $data)) {
            $object->sharedConnection = null;
        }
        if (\array_key_exists('target', $data) && $data['target'] !== null) {
            $object->target = $data['target'];
        }
        elseif (\array_key_exists('target', $data)) {
            $object->target = null;
        }
        if (\array_key_exists('timeoutSeconds', $data) && $data['timeoutSeconds'] !== null) {
            $object->timeoutSeconds = $data['timeoutSeconds'];
        }
        elseif (\array_key_exists('timeoutSeconds', $data)) {
            $object->timeoutSeconds = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('connectionCode', get_object_vars($data)) && null !== ($data->connectionCode ?? null)) {
            $dataArray['connectionCode'] = $data->connectionCode;
        }
        if (array_key_exists('connectionId', get_object_vars($data)) && null !== ($data->connectionId ?? null)) {
            $dataArray['connectionId'] = $data->connectionId;
        }
        if (array_key_exists('dataOnly', get_object_vars($data)) && null !== ($data->dataOnly ?? null)) {
            $dataArray['dataOnly'] = $data->dataOnly;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (array_key_exists('dispatchPoolCode', get_object_vars($data)) && null !== ($data->dispatchPoolCode ?? null)) {
            $dataArray['dispatchPoolCode'] = $data->dispatchPoolCode;
        }
        if (null !== ($data->eventTypes ?? null)) {
            $values = [];
            foreach ($data->eventTypes as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['eventTypes'] = $values;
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
        if (array_key_exists('sharedConnection', get_object_vars($data)) && null !== ($data->sharedConnection ?? null)) {
            $dataArray['sharedConnection'] = $data->sharedConnection;
        }
        if (null !== ($data->target ?? null)) {
            $dataArray['target'] = $data->target;
        }
        if (array_key_exists('timeoutSeconds', get_object_vars($data)) && null !== ($data->timeoutSeconds ?? null)) {
            $dataArray['timeoutSeconds'] = $data->timeoutSeconds;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SyncSubscriptionInputRequest::class => false];
    }
}