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
class LimitsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\Limits::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\Limits::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\Limits();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\Limits::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('maxBodyBytes', $data) && $data['maxBodyBytes'] !== null) {
            $object->maxBodyBytes = $data['maxBodyBytes'];
        }
        elseif (\array_key_exists('maxBodyBytes', $data)) {
            $object->maxBodyBytes = null;
        }
        if (\array_key_exists('maxConcurrency', $data) && $data['maxConcurrency'] !== null) {
            $object->maxConcurrency = $data['maxConcurrency'];
        }
        elseif (\array_key_exists('maxConcurrency', $data)) {
            $object->maxConcurrency = null;
        }
        if (\array_key_exists('memoryMb', $data) && $data['memoryMb'] !== null) {
            $object->memoryMb = $data['memoryMb'];
        }
        elseif (\array_key_exists('memoryMb', $data)) {
            $object->memoryMb = null;
        }
        if (\array_key_exists('timeoutMs', $data) && $data['timeoutMs'] !== null) {
            $object->timeoutMs = $data['timeoutMs'];
        }
        elseif (\array_key_exists('timeoutMs', $data)) {
            $object->timeoutMs = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->maxBodyBytes ?? null)) {
            $dataArray['maxBodyBytes'] = $data->maxBodyBytes;
        }
        if (null !== ($data->maxConcurrency ?? null)) {
            $dataArray['maxConcurrency'] = $data->maxConcurrency;
        }
        if (null !== ($data->memoryMb ?? null)) {
            $dataArray['memoryMb'] = $data->memoryMb;
        }
        if (null !== ($data->timeoutMs ?? null)) {
            $dataArray['timeoutMs'] = $data->timeoutMs;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\Limits::class => false];
    }
}