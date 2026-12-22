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
class IngestionConfigWrittenNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\IngestionConfigWritten::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\IngestionConfigWritten::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\IngestionConfigWritten();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\IngestionConfigWritten::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('schemaChecked', $data) && \is_int($data['schemaChecked'])) {
            $data['schemaChecked'] = (bool) $data['schemaChecked'];
        }
        if (\array_key_exists('valueHidden', $data) && \is_int($data['valueHidden'])) {
            $data['valueHidden'] = (bool) $data['valueHidden'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('ingestions', $data) && $data['ingestions'] !== null) {
            $values = [];
            foreach ($data['ingestions'] as $value) {
                $values[] = $value;
            }
            $object->ingestions = $values;
        }
        elseif (\array_key_exists('ingestions', $data)) {
            $object->ingestions = null;
        }
        if (\array_key_exists('key', $data) && $data['key'] !== null) {
            $object->key = $data['key'];
        }
        elseif (\array_key_exists('key', $data)) {
            $object->key = null;
        }
        if (\array_key_exists('problems', $data) && $data['problems'] !== null) {
            $values_1 = [];
            foreach ($data['problems'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\FieldError::class, 'json', $context);
            }
            $object->problems = $values_1;
        }
        elseif (\array_key_exists('problems', $data)) {
            $object->problems = null;
        }
        if (\array_key_exists('schemaChecked', $data) && $data['schemaChecked'] !== null) {
            $object->schemaChecked = $data['schemaChecked'];
        }
        elseif (\array_key_exists('schemaChecked', $data)) {
            $object->schemaChecked = null;
        }
        if (\array_key_exists('secrets', $data) && $data['secrets'] !== null) {
            $values_2 = [];
            foreach ($data['secrets'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Logres\Generated\Model\IngestionConfigSecret::class, 'json', $context);
            }
            $object->secrets = $values_2;
        }
        elseif (\array_key_exists('secrets', $data)) {
            $object->secrets = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        if (\array_key_exists('value', $data) && $data['value'] !== null) {
            $values_3 = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['value'] as $key => $value_3) {
                $values_3[$key] = $value_3;
            }
            $object->value = $values_3;
        }
        elseif (\array_key_exists('value', $data)) {
            $object->value = null;
        }
        if (\array_key_exists('valueHidden', $data) && $data['valueHidden'] !== null) {
            $object->valueHidden = $data['valueHidden'];
        }
        elseif (\array_key_exists('valueHidden', $data)) {
            $object->valueHidden = null;
        }
        if (\array_key_exists('warnings', $data) && $data['warnings'] !== null) {
            $values_4 = [];
            foreach ($data['warnings'] as $value_4) {
                $values_4[] = $value_4;
            }
            $object->warnings = $values_4;
        }
        elseif (\array_key_exists('warnings', $data)) {
            $object->warnings = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->ingestions ?? null)) {
            $values = [];
            foreach ($data->ingestions as $value) {
                $values[] = $value;
            }
            $dataArray['ingestions'] = $values;
        }
        if (array_key_exists('key', get_object_vars($data)) && null !== ($data->key ?? null)) {
            $dataArray['key'] = $data->key;
        }
        if (array_key_exists('problems', get_object_vars($data)) && null !== ($data->problems ?? null)) {
            $values_1 = [];
            foreach ($data->problems as $value_1) {
                $normalized = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['problems'] = $values_1;
        }
        if (null !== ($data->schemaChecked ?? null)) {
            $dataArray['schemaChecked'] = $data->schemaChecked;
        }
        if (array_key_exists('secrets', get_object_vars($data)) && null !== ($data->secrets ?? null)) {
            $values_2 = [];
            foreach ($data->secrets as $value_2) {
                $normalized_1 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['secrets'] = $values_2;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('value', get_object_vars($data)) && null !== ($data->value ?? null)) {
            $values_3 = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->value as $key => $value_3) {
                $values_3[$key] = $value_3;
            }
            $dataArray['value'] = $values_3;
        }
        if (array_key_exists('valueHidden', get_object_vars($data)) && null !== ($data->valueHidden ?? null)) {
            $dataArray['valueHidden'] = $data->valueHidden;
        }
        if (array_key_exists('warnings', get_object_vars($data)) && null !== ($data->warnings ?? null)) {
            $values_4 = [];
            foreach ($data->warnings as $value_4) {
                $values_4[] = $value_4;
            }
            $dataArray['warnings'] = $values_4;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\IngestionConfigWritten::class => false];
    }
}