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
class DispatchRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\DispatchRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\DispatchRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\DispatchRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\DispatchRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('dispatch', $data) && $data['dispatch'] !== null) {
            $object->dispatch = $this->denormalizer->denormalize($data['dispatch'], \Logres\Generated\Model\Dispatch::class, 'json', $context);
            unset($data['dispatch']);
        }
        elseif (\array_key_exists('dispatch', $data)) {
            $object->dispatch = null;
            unset($data['dispatch']);
        }
        if (\array_key_exists('functionId', $data) && $data['functionId'] !== null) {
            $object->functionId = $data['functionId'];
            unset($data['functionId']);
        }
        elseif (\array_key_exists('functionId', $data)) {
            $object->functionId = null;
            unset($data['functionId']);
        }
        if (\array_key_exists('invocationId', $data) && $data['invocationId'] !== null) {
            $object->invocationId = $data['invocationId'];
            unset($data['invocationId']);
        }
        elseif (\array_key_exists('invocationId', $data)) {
            $object->invocationId = null;
            unset($data['invocationId']);
        }
        if (\array_key_exists('payload', $data) && $data['payload'] !== null) {
            $object->payload = $data['payload'];
            unset($data['payload']);
        }
        elseif (\array_key_exists('payload', $data)) {
            $object->payload = null;
            unset($data['payload']);
        }
        if (\array_key_exists('requestCorrelationId', $data) && $data['requestCorrelationId'] !== null) {
            $object->requestCorrelationId = $data['requestCorrelationId'];
            unset($data['requestCorrelationId']);
        }
        elseif (\array_key_exists('requestCorrelationId', $data)) {
            $object->requestCorrelationId = null;
            unset($data['requestCorrelationId']);
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->version = $data['version'];
            unset($data['version']);
        }
        elseif (\array_key_exists('version', $data)) {
            $object->version = null;
            unset($data['version']);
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
        if (null !== ($data->dispatch ?? null)) {
            $normalized = $this->normalizer->normalize($data->dispatch, 'json', $context);
            $dataArray['dispatch'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->functionId ?? null)) {
            $dataArray['functionId'] = $data->functionId;
        }
        if (array_key_exists('invocationId', get_object_vars($data)) && null !== ($data->invocationId ?? null)) {
            $dataArray['invocationId'] = $data->invocationId;
        }
        if (null !== ($data->payload ?? null)) {
            $dataArray['payload'] = $data->payload;
        }
        if (array_key_exists('requestCorrelationId', get_object_vars($data)) && null !== ($data->requestCorrelationId ?? null)) {
            $dataArray['requestCorrelationId'] = $data->requestCorrelationId;
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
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
        return [\Logres\Generated\Model\DispatchRequest::class => false];
    }
}