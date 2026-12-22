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
class DesiredNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\Desired::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\Desired::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\Desired();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\Desired::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('auth', $data) && $data['auth'] !== null) {
            $object->auth = $this->denormalizer->denormalize($data['auth'], \Logres\Generated\Model\TokenAuth::class, 'json', $context);
        }
        elseif (\array_key_exists('auth', $data)) {
            $object->auth = null;
        }
        if (\array_key_exists('functions', $data) && $data['functions'] !== null) {
            $values = [];
            foreach ($data['functions'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\_Function::class, 'json', $context);
            }
            $object->functions = $values;
        }
        elseif (\array_key_exists('functions', $data)) {
            $object->functions = null;
        }
        if (\array_key_exists('pool', $data) && $data['pool'] !== null) {
            $object->pool = $data['pool'];
        }
        elseif (\array_key_exists('pool', $data)) {
            $object->pool = null;
        }
        if (\array_key_exists('revision', $data) && $data['revision'] !== null) {
            $object->revision = $data['revision'];
        }
        elseif (\array_key_exists('revision', $data)) {
            $object->revision = null;
        }
        if (\array_key_exists('routes', $data) && $data['routes'] !== null) {
            $values_1 = [];
            foreach ($data['routes'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\Route::class, 'json', $context);
            }
            $object->routes = $values_1;
        }
        elseif (\array_key_exists('routes', $data)) {
            $object->routes = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->auth ?? null)) {
            $normalized = $this->normalizer->normalize($data->auth, 'json', $context);
            $dataArray['auth'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->functions ?? null)) {
            $values = [];
            foreach ($data->functions as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['functions'] = $values;
        }
        if (null !== ($data->pool ?? null)) {
            $dataArray['pool'] = $data->pool;
        }
        if (null !== ($data->revision ?? null)) {
            $dataArray['revision'] = $data->revision;
        }
        if (array_key_exists('routes', get_object_vars($data)) && null !== ($data->routes ?? null)) {
            $values_1 = [];
            foreach ($data->routes as $value_1) {
                $normalized_2 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['routes'] = $values_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\Desired::class => false];
    }
}