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
class SyncFlagRequestItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SyncFlagRequestItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SyncFlagRequestItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SyncFlagRequestItem();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SyncFlagRequestItem::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('exposeToClient', $data) && \is_int($data['exposeToClient'])) {
            $data['exposeToClient'] = (bool) $data['exposeToClient'];
        }
        if (\array_key_exists('allowedValues', $data) && $data['allowedValues'] !== null) {
            $values = [];
            foreach ($data['allowedValues'] as $value) {
                $values[] = $value;
            }
            $object->allowedValues = $values;
        }
        elseif (\array_key_exists('allowedValues', $data)) {
            $object->allowedValues = null;
        }
        if (\array_key_exists('defaultValue', $data) && $data['defaultValue'] !== null) {
            $object->defaultValue = $data['defaultValue'];
        }
        elseif (\array_key_exists('defaultValue', $data)) {
            $object->defaultValue = null;
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
        }
        if (\array_key_exists('exposeToClient', $data) && $data['exposeToClient'] !== null) {
            $object->exposeToClient = $data['exposeToClient'];
        }
        elseif (\array_key_exists('exposeToClient', $data)) {
            $object->exposeToClient = null;
        }
        if (\array_key_exists('governance', $data) && $data['governance'] !== null) {
            $object->governance = $data['governance'];
        }
        elseif (\array_key_exists('governance', $data)) {
            $object->governance = null;
        }
        if (\array_key_exists('key', $data) && $data['key'] !== null) {
            $object->key = $data['key'];
        }
        elseif (\array_key_exists('key', $data)) {
            $object->key = null;
        }
        if (\array_key_exists('lifecycle', $data) && $data['lifecycle'] !== null) {
            $object->lifecycle = $data['lifecycle'];
        }
        elseif (\array_key_exists('lifecycle', $data)) {
            $object->lifecycle = null;
        }
        if (\array_key_exists('reviewAfter', $data) && $data['reviewAfter'] !== null) {
            $object->reviewAfter = $data['reviewAfter'];
        }
        elseif (\array_key_exists('reviewAfter', $data)) {
            $object->reviewAfter = null;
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
        if (array_key_exists('allowedValues', get_object_vars($data)) && null !== ($data->allowedValues ?? null)) {
            $values = [];
            foreach ($data->allowedValues as $value) {
                $values[] = $value;
            }
            $dataArray['allowedValues'] = $values;
        }
        if (null !== ($data->defaultValue ?? null)) {
            $dataArray['defaultValue'] = $data->defaultValue;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (array_key_exists('exposeToClient', get_object_vars($data)) && null !== ($data->exposeToClient ?? null)) {
            $dataArray['exposeToClient'] = $data->exposeToClient;
        }
        if (array_key_exists('governance', get_object_vars($data)) && null !== ($data->governance ?? null)) {
            $dataArray['governance'] = $data->governance;
        }
        if (null !== ($data->key ?? null)) {
            $dataArray['key'] = $data->key;
        }
        if (array_key_exists('lifecycle', get_object_vars($data)) && null !== ($data->lifecycle ?? null)) {
            $dataArray['lifecycle'] = $data->lifecycle;
        }
        if (array_key_exists('reviewAfter', get_object_vars($data)) && null !== ($data->reviewAfter ?? null)) {
            $dataArray['reviewAfter'] = $data->reviewAfter;
        }
        if (null !== ($data->valueType ?? null)) {
            $dataArray['valueType'] = $data->valueType;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SyncFlagRequestItem::class => false];
    }
}