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
class UpdateFunctionRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\UpdateFunctionRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\UpdateFunctionRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\UpdateFunctionRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\UpdateFunctionRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('clearPool', $data) && \is_int($data['clearPool'])) {
            $data['clearPool'] = (bool) $data['clearPool'];
        }
        if (\array_key_exists('clearServiceAccount', $data) && \is_int($data['clearServiceAccount'])) {
            $data['clearServiceAccount'] = (bool) $data['clearServiceAccount'];
        }
        if (\array_key_exists('warm', $data) && \is_int($data['warm'])) {
            $data['warm'] = (bool) $data['warm'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('clearPool', $data) && $data['clearPool'] !== null) {
            $object->clearPool = $data['clearPool'];
            unset($data['clearPool']);
        }
        elseif (\array_key_exists('clearPool', $data)) {
            $object->clearPool = null;
            unset($data['clearPool']);
        }
        if (\array_key_exists('clearServiceAccount', $data) && $data['clearServiceAccount'] !== null) {
            $object->clearServiceAccount = $data['clearServiceAccount'];
            unset($data['clearServiceAccount']);
        }
        elseif (\array_key_exists('clearServiceAccount', $data)) {
            $object->clearServiceAccount = null;
            unset($data['clearServiceAccount']);
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
            unset($data['description']);
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
            unset($data['description']);
        }
        if (\array_key_exists('limits', $data) && $data['limits'] !== null) {
            $object->limits = $this->denormalizer->denormalize($data['limits'], \Logres\Generated\Model\LimitsDTO::class, 'json', $context);
            unset($data['limits']);
        }
        elseif (\array_key_exists('limits', $data)) {
            $object->limits = null;
            unset($data['limits']);
        }
        if (\array_key_exists('pool', $data) && $data['pool'] !== null) {
            $object->pool = $data['pool'];
            unset($data['pool']);
        }
        elseif (\array_key_exists('pool', $data)) {
            $object->pool = null;
            unset($data['pool']);
        }
        if (\array_key_exists('serviceAccountId', $data) && $data['serviceAccountId'] !== null) {
            $object->serviceAccountId = $data['serviceAccountId'];
            unset($data['serviceAccountId']);
        }
        elseif (\array_key_exists('serviceAccountId', $data)) {
            $object->serviceAccountId = null;
            unset($data['serviceAccountId']);
        }
        if (\array_key_exists('warm', $data) && $data['warm'] !== null) {
            $object->warm = $data['warm'];
            unset($data['warm']);
        }
        elseif (\array_key_exists('warm', $data)) {
            $object->warm = null;
            unset($data['warm']);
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
        if (array_key_exists('clearPool', get_object_vars($data)) && null !== ($data->clearPool ?? null)) {
            $dataArray['clearPool'] = $data->clearPool;
        }
        if (array_key_exists('clearServiceAccount', get_object_vars($data)) && null !== ($data->clearServiceAccount ?? null)) {
            $dataArray['clearServiceAccount'] = $data->clearServiceAccount;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (array_key_exists('limits', get_object_vars($data)) && null !== ($data->limits ?? null)) {
            $normalized = $this->normalizer->normalize($data->limits, 'json', $context);
            $dataArray['limits'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('pool', get_object_vars($data)) && null !== ($data->pool ?? null)) {
            $dataArray['pool'] = $data->pool;
        }
        if (array_key_exists('serviceAccountId', get_object_vars($data)) && null !== ($data->serviceAccountId ?? null)) {
            $dataArray['serviceAccountId'] = $data->serviceAccountId;
        }
        if (array_key_exists('warm', get_object_vars($data)) && null !== ($data->warm ?? null)) {
            $dataArray['warm'] = $data->warm;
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
        return [\Logres\Generated\Model\UpdateFunctionRequest::class => false];
    }
}