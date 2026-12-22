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
class PushSettingsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PushSettings::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PushSettings::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PushSettings();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PushSettings::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('paused', $data) && \is_int($data['paused'])) {
            $data['paused'] = (bool) $data['paused'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('maxDataBytes', $data) && $data['maxDataBytes'] !== null) {
            $object->maxDataBytes = $data['maxDataBytes'];
            unset($data['maxDataBytes']);
        }
        elseif (\array_key_exists('maxDataBytes', $data)) {
            $object->maxDataBytes = null;
            unset($data['maxDataBytes']);
        }
        if (\array_key_exists('maxStreams', $data) && $data['maxStreams'] !== null) {
            $object->maxStreams = $data['maxStreams'];
            unset($data['maxStreams']);
        }
        elseif (\array_key_exists('maxStreams', $data)) {
            $object->maxStreams = null;
            unset($data['maxStreams']);
        }
        if (\array_key_exists('paused', $data) && $data['paused'] !== null) {
            $object->paused = $data['paused'];
            unset($data['paused']);
        }
        elseif (\array_key_exists('paused', $data)) {
            $object->paused = null;
            unset($data['paused']);
        }
        if (\array_key_exists('publishBurst', $data) && $data['publishBurst'] !== null) {
            $object->publishBurst = $data['publishBurst'];
            unset($data['publishBurst']);
        }
        elseif (\array_key_exists('publishBurst', $data)) {
            $object->publishBurst = null;
            unset($data['publishBurst']);
        }
        if (\array_key_exists('publishRate', $data) && $data['publishRate'] !== null) {
            $object->publishRate = $data['publishRate'];
            unset($data['publishRate']);
        }
        elseif (\array_key_exists('publishRate', $data)) {
            $object->publishRate = null;
            unset($data['publishRate']);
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
        if (array_key_exists('maxDataBytes', get_object_vars($data)) && null !== ($data->maxDataBytes ?? null)) {
            $dataArray['maxDataBytes'] = $data->maxDataBytes;
        }
        if (array_key_exists('maxStreams', get_object_vars($data)) && null !== ($data->maxStreams ?? null)) {
            $dataArray['maxStreams'] = $data->maxStreams;
        }
        if (null !== ($data->paused ?? null)) {
            $dataArray['paused'] = $data->paused;
        }
        if (array_key_exists('publishBurst', get_object_vars($data)) && null !== ($data->publishBurst ?? null)) {
            $dataArray['publishBurst'] = $data->publishBurst;
        }
        if (array_key_exists('publishRate', get_object_vars($data)) && null !== ($data->publishRate ?? null)) {
            $dataArray['publishRate'] = $data->publishRate;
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
        return [\Logres\Generated\Model\PushSettings::class => false];
    }
}