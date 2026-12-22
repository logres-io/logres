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
class TestAnswerNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\TestAnswer::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\TestAnswer::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\TestAnswer();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\TestAnswer::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('excerpt', $data) && $data['excerpt'] !== null) {
            $object->excerpt = $data['excerpt'];
            unset($data['excerpt']);
        }
        elseif (\array_key_exists('excerpt', $data)) {
            $object->excerpt = null;
            unset($data['excerpt']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('outcome', $data) && $data['outcome'] !== null) {
            $object->outcome = $data['outcome'];
            unset($data['outcome']);
        }
        elseif (\array_key_exists('outcome', $data)) {
            $object->outcome = null;
            unset($data['outcome']);
        }
        if (\array_key_exists('records', $data) && $data['records'] !== null) {
            $object->records = $data['records'];
            unset($data['records']);
        }
        elseif (\array_key_exists('records', $data)) {
            $object->records = null;
            unset($data['records']);
        }
        if (\array_key_exists('steps', $data) && $data['steps'] !== null) {
            $values = [];
            foreach ($data['steps'] as $value) {
                $values[] = $value;
            }
            $object->steps = $values;
            unset($data['steps']);
        }
        elseif (\array_key_exists('steps', $data)) {
            $object->steps = null;
            unset($data['steps']);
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
        if (array_key_exists('excerpt', get_object_vars($data)) && null !== ($data->excerpt ?? null)) {
            $dataArray['excerpt'] = $data->excerpt;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->outcome ?? null)) {
            $dataArray['outcome'] = $data->outcome;
        }
        if (array_key_exists('records', get_object_vars($data)) && null !== ($data->records ?? null)) {
            $dataArray['records'] = $data->records;
        }
        if (null !== ($data->steps ?? null)) {
            $values = [];
            foreach ($data->steps as $value) {
                $values[] = $value;
            }
            $dataArray['steps'] = $values;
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
        return [\Logres\Generated\Model\TestAnswer::class => false];
    }
}