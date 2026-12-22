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
class SetIngestionConfigRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SetIngestionConfigRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SetIngestionConfigRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SetIngestionConfigRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SetIngestionConfigRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('secretFields', $data) && $data['secretFields'] !== null) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['secretFields'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->secretFields = $values;
            unset($data['secretFields']);
        }
        elseif (\array_key_exists('secretFields', $data)) {
            $object->secretFields = null;
            unset($data['secretFields']);
        }
        if (\array_key_exists('secrets', $data) && $data['secrets'] !== null) {
            $values_1 = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['secrets'] as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $object->secrets = $values_1;
            unset($data['secrets']);
        }
        elseif (\array_key_exists('secrets', $data)) {
            $object->secrets = null;
            unset($data['secrets']);
        }
        if (\array_key_exists('value', $data) && $data['value'] !== null) {
            $values_2 = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['value'] as $key_2 => $value_2) {
                $values_2[$key_2] = $value_2;
            }
            $object->value = $values_2;
            unset($data['value']);
        }
        elseif (\array_key_exists('value', $data)) {
            $object->value = null;
            unset($data['value']);
        }
        foreach ($data as $key_3 => $value_3) {
            if (preg_match('/.*/', (string) $key_3)) {
                $object[$key_3] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('secretFields', get_object_vars($data)) && null !== ($data->secretFields ?? null)) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->secretFields as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['secretFields'] = $values;
        }
        if (array_key_exists('secrets', get_object_vars($data)) && null !== ($data->secrets ?? null)) {
            $values_1 = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->secrets as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $dataArray['secrets'] = $values_1;
        }
        if (null !== ($data->value ?? null)) {
            $values_2 = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->value as $key_2 => $value_2) {
                $values_2[$key_2] = $value_2;
            }
            $dataArray['value'] = $values_2;
        }
        foreach ($data->additionalPropertyEntries() as $key_3 => $value_3) {
            if (preg_match('/.*/', (string) $key_3)) {
                $dataArray[$key_3] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SetIngestionConfigRequest::class => false];
    }
}