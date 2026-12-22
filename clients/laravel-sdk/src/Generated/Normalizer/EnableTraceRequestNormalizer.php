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
class EnableTraceRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\EnableTraceRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\EnableTraceRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\EnableTraceRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\EnableTraceRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('indefinite', $data) && \is_int($data['indefinite'])) {
            $data['indefinite'] = (bool) $data['indefinite'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('indefinite', $data) && $data['indefinite'] !== null) {
            $object->indefinite = $data['indefinite'];
            unset($data['indefinite']);
        }
        elseif (\array_key_exists('indefinite', $data)) {
            $object->indefinite = null;
            unset($data['indefinite']);
        }
        if (\array_key_exists('minutes', $data) && $data['minutes'] !== null) {
            $object->minutes = $data['minutes'];
            unset($data['minutes']);
        }
        elseif (\array_key_exists('minutes', $data)) {
            $object->minutes = null;
            unset($data['minutes']);
        }
        if (\array_key_exists('sampleRate', $data) && $data['sampleRate'] !== null) {
            $object->sampleRate = $data['sampleRate'];
            unset($data['sampleRate']);
        }
        elseif (\array_key_exists('sampleRate', $data)) {
            $object->sampleRate = null;
            unset($data['sampleRate']);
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
        if (array_key_exists('indefinite', get_object_vars($data)) && null !== ($data->indefinite ?? null)) {
            $dataArray['indefinite'] = $data->indefinite;
        }
        if (array_key_exists('minutes', get_object_vars($data)) && null !== ($data->minutes ?? null)) {
            $dataArray['minutes'] = $data->minutes;
        }
        if (array_key_exists('sampleRate', get_object_vars($data)) && null !== ($data->sampleRate ?? null)) {
            $dataArray['sampleRate'] = $data->sampleRate;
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
        return [\Logres\Generated\Model\EnableTraceRequest::class => false];
    }
}