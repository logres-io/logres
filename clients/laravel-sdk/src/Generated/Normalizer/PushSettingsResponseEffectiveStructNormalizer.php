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
class PushSettingsResponseEffectiveStructNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PushSettingsResponseEffectiveStruct::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PushSettingsResponseEffectiveStruct::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PushSettingsResponseEffectiveStruct();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PushSettingsResponseEffectiveStruct::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('maxDataBytes', $data) && $data['maxDataBytes'] !== null) {
            $object->maxDataBytes = $data['maxDataBytes'];
        }
        elseif (\array_key_exists('maxDataBytes', $data)) {
            $object->maxDataBytes = null;
        }
        if (\array_key_exists('maxStreams', $data) && $data['maxStreams'] !== null) {
            $object->maxStreams = $data['maxStreams'];
        }
        elseif (\array_key_exists('maxStreams', $data)) {
            $object->maxStreams = null;
        }
        if (\array_key_exists('publishBurst', $data) && $data['publishBurst'] !== null) {
            $object->publishBurst = $data['publishBurst'];
        }
        elseif (\array_key_exists('publishBurst', $data)) {
            $object->publishBurst = null;
        }
        if (\array_key_exists('publishRate', $data) && $data['publishRate'] !== null) {
            $object->publishRate = $data['publishRate'];
        }
        elseif (\array_key_exists('publishRate', $data)) {
            $object->publishRate = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->maxDataBytes ?? null)) {
            $dataArray['maxDataBytes'] = $data->maxDataBytes;
        }
        if (null !== ($data->maxStreams ?? null)) {
            $dataArray['maxStreams'] = $data->maxStreams;
        }
        if (null !== ($data->publishBurst ?? null)) {
            $dataArray['publishBurst'] = $data->publishBurst;
        }
        if (null !== ($data->publishRate ?? null)) {
            $dataArray['publishRate'] = $data->publishRate;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\PushSettingsResponseEffectiveStruct::class => false];
    }
}