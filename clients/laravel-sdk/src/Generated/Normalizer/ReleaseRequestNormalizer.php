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
class ReleaseRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ReleaseRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ReleaseRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ReleaseRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ReleaseRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('goodbye', $data) && \is_int($data['goodbye'])) {
            $data['goodbye'] = (bool) $data['goodbye'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('goodbye', $data) && $data['goodbye'] !== null) {
            $object->goodbye = $data['goodbye'];
            unset($data['goodbye']);
        }
        elseif (\array_key_exists('goodbye', $data)) {
            $object->goodbye = null;
            unset($data['goodbye']);
        }
        if (\array_key_exists('ingestionIds', $data) && $data['ingestionIds'] !== null) {
            $values = [];
            foreach ($data['ingestionIds'] as $value) {
                $values[] = $value;
            }
            $object->ingestionIds = $values;
            unset($data['ingestionIds']);
        }
        elseif (\array_key_exists('ingestionIds', $data)) {
            $object->ingestionIds = null;
            unset($data['ingestionIds']);
        }
        if (\array_key_exists('instanceId', $data) && $data['instanceId'] !== null) {
            $object->instanceId = $data['instanceId'];
            unset($data['instanceId']);
        }
        elseif (\array_key_exists('instanceId', $data)) {
            $object->instanceId = null;
            unset($data['instanceId']);
        }
        if (\array_key_exists('runtimeId', $data) && $data['runtimeId'] !== null) {
            $object->runtimeId = $data['runtimeId'];
            unset($data['runtimeId']);
        }
        elseif (\array_key_exists('runtimeId', $data)) {
            $object->runtimeId = null;
            unset($data['runtimeId']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->goodbye ?? null)) {
            $dataArray['goodbye'] = $data->goodbye;
        }
        if (null !== ($data->ingestionIds ?? null)) {
            $values = [];
            foreach ($data->ingestionIds as $value) {
                $values[] = $value;
            }
            $dataArray['ingestionIds'] = $values;
        }
        if (array_key_exists('instanceId', get_object_vars($data)) && null !== ($data->instanceId ?? null)) {
            $dataArray['instanceId'] = $data->instanceId;
        }
        if (null !== ($data->runtimeId ?? null)) {
            $dataArray['runtimeId'] = $data->runtimeId;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ReleaseRequest::class => false];
    }
}