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
class PollResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PollResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PollResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PollResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PollResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('asOf', $data) && $data['asOf'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['asOf']);
            if (false === $date) {
                if (is_string($data['asOf']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['asOf'])) {
                    try {
                        $date = new \DateTime($data['asOf']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['asOf'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['asOf'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->asOf = $date;
        }
        elseif (\array_key_exists('asOf', $data)) {
            $object->asOf = null;
        }
        if (\array_key_exists('ingestions', $data) && $data['ingestions'] !== null) {
            $values = [];
            foreach ($data['ingestions'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\RuntimeIngestion::class, 'json', $context);
            }
            $object->ingestions = $values;
        }
        elseif (\array_key_exists('ingestions', $data)) {
            $object->ingestions = null;
        }
        if (\array_key_exists('leaseFor', $data) && $data['leaseFor'] !== null) {
            $object->leaseFor = $data['leaseFor'];
        }
        elseif (\array_key_exists('leaseFor', $data)) {
            $object->leaseFor = null;
        }
        if (\array_key_exists('tests', $data) && $data['tests'] !== null) {
            $values_1 = [];
            foreach ($data['tests'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\RuntimeTest::class, 'json', $context);
            }
            $object->tests = $values_1;
        }
        elseif (\array_key_exists('tests', $data)) {
            $object->tests = null;
        }
        if (\array_key_exists('traces', $data) && $data['traces'] !== null) {
            $values_2 = [];
            foreach ($data['traces'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Logres\Generated\Model\RuntimeTrace::class, 'json', $context);
            }
            $object->traces = $values_2;
        }
        elseif (\array_key_exists('traces', $data)) {
            $object->traces = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->asOf ?? null)) {
            $dataArray['asOf'] = $data->asOf->format('000000' === $data->asOf->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->ingestions ?? null)) {
            $values = [];
            foreach ($data->ingestions as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['ingestions'] = $values;
        }
        if (null !== ($data->leaseFor ?? null)) {
            $dataArray['leaseFor'] = $data->leaseFor;
        }
        if (null !== ($data->tests ?? null)) {
            $values_1 = [];
            foreach ($data->tests as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['tests'] = $values_1;
        }
        if (array_key_exists('traces', get_object_vars($data)) && null !== ($data->traces ?? null)) {
            $values_2 = [];
            foreach ($data->traces as $value_2) {
                $normalized_2 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['traces'] = $values_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\PollResponse::class => false];
    }
}