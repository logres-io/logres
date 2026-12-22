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
class SnapshotFlagStateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SnapshotFlagState::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SnapshotFlagState::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SnapshotFlagState();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SnapshotFlagState::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('killed', $data) && \is_int($data['killed'])) {
            $data['killed'] = (bool) $data['killed'];
        }
        if (\array_key_exists('clientOverrides', $data) && $data['clientOverrides'] !== null) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['clientOverrides'] as $key => $value) {
                $values[$key] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\SnapshotClientOverride::class, 'json', $context);
            }
            $object->clientOverrides = $values;
        }
        elseif (\array_key_exists('clientOverrides', $data)) {
            $object->clientOverrides = null;
        }
        if (\array_key_exists('defaultValue', $data) && $data['defaultValue'] !== null) {
            $object->defaultValue = $data['defaultValue'];
        }
        elseif (\array_key_exists('defaultValue', $data)) {
            $object->defaultValue = null;
        }
        if (\array_key_exists('key', $data) && $data['key'] !== null) {
            $object->key = $data['key'];
        }
        elseif (\array_key_exists('key', $data)) {
            $object->key = null;
        }
        if (\array_key_exists('killed', $data) && $data['killed'] !== null) {
            $object->killed = $data['killed'];
        }
        elseif (\array_key_exists('killed', $data)) {
            $object->killed = null;
        }
        if (\array_key_exists('rules', $data) && $data['rules'] !== null) {
            $values_1 = [];
            foreach ($data['rules'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\Rule::class, 'json', $context);
            }
            $object->rules = $values_1;
        }
        elseif (\array_key_exists('rules', $data)) {
            $object->rules = null;
        }
        if (\array_key_exists('salt', $data) && $data['salt'] !== null) {
            $object->salt = $data['salt'];
        }
        elseif (\array_key_exists('salt', $data)) {
            $object->salt = null;
        }
        if (\array_key_exists('valueType', $data) && $data['valueType'] !== null) {
            $object->valueType = $data['valueType'];
        }
        elseif (\array_key_exists('valueType', $data)) {
            $object->valueType = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('clientOverrides', get_object_vars($data)) && null !== ($data->clientOverrides ?? null)) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->clientOverrides as $key => $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[$key] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['clientOverrides'] = $values;
        }
        if (null !== ($data->defaultValue ?? null)) {
            $dataArray['defaultValue'] = $data->defaultValue;
        }
        if (null !== ($data->key ?? null)) {
            $dataArray['key'] = $data->key;
        }
        if (null !== ($data->killed ?? null)) {
            $dataArray['killed'] = $data->killed;
        }
        if (array_key_exists('rules', get_object_vars($data)) && null !== ($data->rules ?? null)) {
            $values_1 = [];
            foreach ($data->rules as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['rules'] = $values_1;
        }
        if (array_key_exists('salt', get_object_vars($data)) && null !== ($data->salt ?? null)) {
            $dataArray['salt'] = $data->salt;
        }
        if (null !== ($data->valueType ?? null)) {
            $dataArray['valueType'] = $data->valueType;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SnapshotFlagState::class => false];
    }
}