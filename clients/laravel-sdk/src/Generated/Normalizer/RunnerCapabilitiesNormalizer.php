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
class RunnerCapabilitiesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\RunnerCapabilities::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\RunnerCapabilities::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\RunnerCapabilities();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\RunnerCapabilities::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('extra', $data) && $data['extra'] !== null) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['extra'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->extra = $values;
        }
        elseif (\array_key_exists('extra', $data)) {
            $object->extra = null;
        }
        if (\array_key_exists('protocol', $data) && $data['protocol'] !== null) {
            $object->protocol = $data['protocol'];
        }
        elseif (\array_key_exists('protocol', $data)) {
            $object->protocol = null;
        }
        if (\array_key_exists('runnerKind', $data) && $data['runnerKind'] !== null) {
            $object->runnerKind = $data['runnerKind'];
        }
        elseif (\array_key_exists('runnerKind', $data)) {
            $object->runnerKind = null;
        }
        if (\array_key_exists('runtimes', $data) && $data['runtimes'] !== null) {
            $values_1 = [];
            foreach ($data['runtimes'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->runtimes = $values_1;
        }
        elseif (\array_key_exists('runtimes', $data)) {
            $object->runtimes = null;
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->version = $data['version'];
        }
        elseif (\array_key_exists('version', $data)) {
            $object->version = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('extra', get_object_vars($data)) && null !== ($data->extra ?? null)) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->extra as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['extra'] = $values;
        }
        if (null !== ($data->protocol ?? null)) {
            $dataArray['protocol'] = $data->protocol;
        }
        if (array_key_exists('runnerKind', get_object_vars($data)) && null !== ($data->runnerKind ?? null)) {
            $dataArray['runnerKind'] = $data->runnerKind;
        }
        if (null !== ($data->runtimes ?? null)) {
            $values_1 = [];
            foreach ($data->runtimes as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['runtimes'] = $values_1;
        }
        if (array_key_exists('version', get_object_vars($data)) && null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\RunnerCapabilities::class => false];
    }
}