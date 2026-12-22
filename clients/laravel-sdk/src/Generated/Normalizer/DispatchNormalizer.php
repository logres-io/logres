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
class DispatchNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\Dispatch::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\Dispatch::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\Dispatch();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\Dispatch::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('causationId', $data) && $data['causationId'] !== null) {
            $object->causationId = $data['causationId'];
        }
        elseif (\array_key_exists('causationId', $data)) {
            $object->causationId = null;
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
        }
        if (\array_key_exists('contentType', $data) && $data['contentType'] !== null) {
            $object->contentType = $data['contentType'];
        }
        elseif (\array_key_exists('contentType', $data)) {
            $object->contentType = null;
        }
        if (\array_key_exists('correlationId', $data) && $data['correlationId'] !== null) {
            $object->correlationId = $data['correlationId'];
        }
        elseif (\array_key_exists('correlationId', $data)) {
            $object->correlationId = null;
        }
        if (\array_key_exists('dataOnly', $data) && $data['dataOnly'] !== null) {
            $object->dataOnly = $data['dataOnly'];
        }
        elseif (\array_key_exists('dataOnly', $data)) {
            $object->dataOnly = null;
        }
        if (\array_key_exists('descriptor', $data) && $data['descriptor'] !== null) {
            $object->descriptor = $data['descriptor'];
        }
        elseif (\array_key_exists('descriptor', $data)) {
            $object->descriptor = null;
        }
        if (\array_key_exists('maxRetries', $data) && $data['maxRetries'] !== null) {
            $object->maxRetries = $data['maxRetries'];
        }
        elseif (\array_key_exists('maxRetries', $data)) {
            $object->maxRetries = null;
        }
        if (\array_key_exists('messageGroup', $data) && $data['messageGroup'] !== null) {
            $object->messageGroup = $data['messageGroup'];
        }
        elseif (\array_key_exists('messageGroup', $data)) {
            $object->messageGroup = null;
        }
        if (\array_key_exists('metadata', $data) && $data['metadata'] !== null) {
            $values = [];
            foreach ($data['metadata'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\KV::class, 'json', $context);
            }
            $object->metadata = $values;
        }
        elseif (\array_key_exists('metadata', $data)) {
            $object->metadata = null;
        }
        if (\array_key_exists('mode', $data) && $data['mode'] !== null) {
            $object->mode = $data['mode'];
        }
        elseif (\array_key_exists('mode', $data)) {
            $object->mode = null;
        }
        if (\array_key_exists('path', $data) && $data['path'] !== null) {
            $object->path = $data['path'];
        }
        elseif (\array_key_exists('path', $data)) {
            $object->path = null;
        }
        if (\array_key_exists('subject', $data) && $data['subject'] !== null) {
            $object->subject = $data['subject'];
        }
        elseif (\array_key_exists('subject', $data)) {
            $object->subject = null;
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
        if (array_key_exists('causationId', get_object_vars($data)) && null !== ($data->causationId ?? null)) {
            $dataArray['causationId'] = $data->causationId;
        }
        if (array_key_exists('code', get_object_vars($data)) && null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('contentType', get_object_vars($data)) && null !== ($data->contentType ?? null)) {
            $dataArray['contentType'] = $data->contentType;
        }
        if (array_key_exists('correlationId', get_object_vars($data)) && null !== ($data->correlationId ?? null)) {
            $dataArray['correlationId'] = $data->correlationId;
        }
        if (array_key_exists('dataOnly', get_object_vars($data)) && null !== ($data->dataOnly ?? null)) {
            $dataArray['dataOnly'] = $data->dataOnly;
        }
        if (array_key_exists('descriptor', get_object_vars($data)) && null !== ($data->descriptor ?? null)) {
            $dataArray['descriptor'] = $data->descriptor;
        }
        if (array_key_exists('maxRetries', get_object_vars($data)) && null !== ($data->maxRetries ?? null)) {
            $dataArray['maxRetries'] = $data->maxRetries;
        }
        if (array_key_exists('messageGroup', get_object_vars($data)) && null !== ($data->messageGroup ?? null)) {
            $dataArray['messageGroup'] = $data->messageGroup;
        }
        if (array_key_exists('metadata', get_object_vars($data)) && null !== ($data->metadata ?? null)) {
            $values = [];
            foreach ($data->metadata as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['metadata'] = $values;
        }
        if (array_key_exists('mode', get_object_vars($data)) && null !== ($data->mode ?? null)) {
            $dataArray['mode'] = $data->mode;
        }
        if (null !== ($data->path ?? null)) {
            $dataArray['path'] = $data->path;
        }
        if (array_key_exists('subject', get_object_vars($data)) && null !== ($data->subject ?? null)) {
            $dataArray['subject'] = $data->subject;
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
        return [\Logres\Generated\Model\Dispatch::class => false];
    }
}