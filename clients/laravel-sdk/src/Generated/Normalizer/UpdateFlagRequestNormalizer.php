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
class UpdateFlagRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\UpdateFlagRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\UpdateFlagRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\UpdateFlagRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\UpdateFlagRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('clearDefaultOverride', $data) && \is_int($data['clearDefaultOverride'])) {
            $data['clearDefaultOverride'] = (bool) $data['clearDefaultOverride'];
        }
        if (\array_key_exists('killed', $data) && \is_int($data['killed'])) {
            $data['killed'] = (bool) $data['killed'];
        }
        if (\array_key_exists('rotateSalt', $data) && \is_int($data['rotateSalt'])) {
            $data['rotateSalt'] = (bool) $data['rotateSalt'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('clearDefaultOverride', $data) && $data['clearDefaultOverride'] !== null) {
            $object->clearDefaultOverride = $data['clearDefaultOverride'];
            unset($data['clearDefaultOverride']);
        }
        elseif (\array_key_exists('clearDefaultOverride', $data)) {
            $object->clearDefaultOverride = null;
            unset($data['clearDefaultOverride']);
        }
        if (\array_key_exists('defaultOverride', $data) && $data['defaultOverride'] !== null) {
            $object->defaultOverride = $data['defaultOverride'];
            unset($data['defaultOverride']);
        }
        elseif (\array_key_exists('defaultOverride', $data)) {
            $object->defaultOverride = null;
            unset($data['defaultOverride']);
        }
        if (\array_key_exists('killed', $data) && $data['killed'] !== null) {
            $object->killed = $data['killed'];
            unset($data['killed']);
        }
        elseif (\array_key_exists('killed', $data)) {
            $object->killed = null;
            unset($data['killed']);
        }
        if (\array_key_exists('rotateSalt', $data) && $data['rotateSalt'] !== null) {
            $object->rotateSalt = $data['rotateSalt'];
            unset($data['rotateSalt']);
        }
        elseif (\array_key_exists('rotateSalt', $data)) {
            $object->rotateSalt = null;
            unset($data['rotateSalt']);
        }
        if (\array_key_exists('rules', $data) && $data['rules'] !== null) {
            $values = [];
            foreach ($data['rules'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\RuleDTO::class, 'json', $context);
            }
            $object->rules = $values;
            unset($data['rules']);
        }
        elseif (\array_key_exists('rules', $data)) {
            $object->rules = null;
            unset($data['rules']);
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
        if (array_key_exists('clearDefaultOverride', get_object_vars($data)) && null !== ($data->clearDefaultOverride ?? null)) {
            $dataArray['clearDefaultOverride'] = $data->clearDefaultOverride;
        }
        if (array_key_exists('defaultOverride', get_object_vars($data)) && null !== ($data->defaultOverride ?? null)) {
            $dataArray['defaultOverride'] = $data->defaultOverride;
        }
        if (array_key_exists('killed', get_object_vars($data)) && null !== ($data->killed ?? null)) {
            $dataArray['killed'] = $data->killed;
        }
        if (array_key_exists('rotateSalt', get_object_vars($data)) && null !== ($data->rotateSalt ?? null)) {
            $dataArray['rotateSalt'] = $data->rotateSalt;
        }
        if (array_key_exists('rules', get_object_vars($data)) && null !== ($data->rules ?? null)) {
            $values = [];
            foreach ($data->rules as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['rules'] = $values;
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
        return [\Logres\Generated\Model\UpdateFlagRequest::class => false];
    }
}