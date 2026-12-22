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
class EventTypeBindingDTONormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\EventTypeBindingDTO::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\EventTypeBindingDTO::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\EventTypeBindingDTO();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\EventTypeBindingDTO::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('eventTypeCode', $data) && $data['eventTypeCode'] !== null) {
            $object->eventTypeCode = $data['eventTypeCode'];
        }
        elseif (\array_key_exists('eventTypeCode', $data)) {
            $object->eventTypeCode = null;
        }
        if (\array_key_exists('eventTypeId', $data) && $data['eventTypeId'] !== null) {
            $object->eventTypeId = $data['eventTypeId'];
        }
        elseif (\array_key_exists('eventTypeId', $data)) {
            $object->eventTypeId = null;
        }
        if (\array_key_exists('filter', $data) && $data['filter'] !== null) {
            $object->filter = $data['filter'];
        }
        elseif (\array_key_exists('filter', $data)) {
            $object->filter = null;
        }
        if (\array_key_exists('specVersion', $data) && $data['specVersion'] !== null) {
            $object->specVersion = $data['specVersion'];
        }
        elseif (\array_key_exists('specVersion', $data)) {
            $object->specVersion = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->eventTypeCode ?? null)) {
            $dataArray['eventTypeCode'] = $data->eventTypeCode;
        }
        if (array_key_exists('eventTypeId', get_object_vars($data)) && null !== ($data->eventTypeId ?? null)) {
            $dataArray['eventTypeId'] = $data->eventTypeId;
        }
        if (array_key_exists('filter', get_object_vars($data)) && null !== ($data->filter ?? null)) {
            $dataArray['filter'] = $data->filter;
        }
        if (array_key_exists('specVersion', get_object_vars($data)) && null !== ($data->specVersion ?? null)) {
            $dataArray['specVersion'] = $data->specVersion;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\EventTypeBindingDTO::class => false];
    }
}