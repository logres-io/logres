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
class PushSyncResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PushSyncResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PushSyncResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PushSyncResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PushSyncResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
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
        if (\array_key_exists('keys', $data) && $data['keys'] !== null) {
            $object->keys = $this->denormalizer->denormalize($data['keys'], \Logres\Generated\Model\PushSyncCounts::class, 'json', $context);
        }
        elseif (\array_key_exists('keys', $data)) {
            $object->keys = null;
        }
        if (\array_key_exists('rules', $data) && $data['rules'] !== null) {
            $object->rules = $this->denormalizer->denormalize($data['rules'], \Logres\Generated\Model\PushSyncCounts::class, 'json', $context);
        }
        elseif (\array_key_exists('rules', $data)) {
            $object->rules = null;
        }
        if (\array_key_exists('syncedKids', $data) && $data['syncedKids'] !== null) {
            $values = [];
            foreach ($data['syncedKids'] as $value) {
                $values[] = $value;
            }
            $object->syncedKids = $values;
        }
        elseif (\array_key_exists('syncedKids', $data)) {
            $object->syncedKids = null;
        }
        if (\array_key_exists('syncedPatterns', $data) && $data['syncedPatterns'] !== null) {
            $values_1 = [];
            foreach ($data['syncedPatterns'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->syncedPatterns = $values_1;
        }
        elseif (\array_key_exists('syncedPatterns', $data)) {
            $object->syncedPatterns = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (null !== ($data->keys ?? null)) {
            $normalized = $this->normalizer->normalize($data->keys, 'json', $context);
            $dataArray['keys'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->rules ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->rules, 'json', $context);
            $dataArray['rules'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (null !== ($data->syncedKids ?? null)) {
            $values = [];
            foreach ($data->syncedKids as $value) {
                $values[] = $value;
            }
            $dataArray['syncedKids'] = $values;
        }
        if (null !== ($data->syncedPatterns ?? null)) {
            $values_1 = [];
            foreach ($data->syncedPatterns as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['syncedPatterns'] = $values_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\PushSyncResponse::class => false];
    }
}