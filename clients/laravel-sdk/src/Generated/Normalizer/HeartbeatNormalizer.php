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
class HeartbeatNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\Heartbeat::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\Heartbeat::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\Heartbeat();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\Heartbeat::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('budget', $data) && $data['budget'] !== null) {
            $object->budget = $this->denormalizer->denormalize($data['budget'], \Logres\Generated\Model\BudgetReport::class, 'json', $context);
            unset($data['budget']);
        }
        elseif (\array_key_exists('budget', $data)) {
            $object->budget = null;
            unset($data['budget']);
        }
        if (\array_key_exists('capabilities', $data) && $data['capabilities'] !== null) {
            $object->capabilities = $this->denormalizer->denormalize($data['capabilities'], \Logres\Generated\Model\RunnerCapabilities::class, 'json', $context);
            unset($data['capabilities']);
        }
        elseif (\array_key_exists('capabilities', $data)) {
            $object->capabilities = null;
            unset($data['capabilities']);
        }
        if (\array_key_exists('pool', $data) && $data['pool'] !== null) {
            $object->pool = $data['pool'];
            unset($data['pool']);
        }
        elseif (\array_key_exists('pool', $data)) {
            $object->pool = null;
            unset($data['pool']);
        }
        if (\array_key_exists('revision', $data) && $data['revision'] !== null) {
            $object->revision = $data['revision'];
            unset($data['revision']);
        }
        elseif (\array_key_exists('revision', $data)) {
            $object->revision = null;
            unset($data['revision']);
        }
        if (\array_key_exists('runnerId', $data) && $data['runnerId'] !== null) {
            $object->runnerId = $data['runnerId'];
            unset($data['runnerId']);
        }
        elseif (\array_key_exists('runnerId', $data)) {
            $object->runnerId = null;
            unset($data['runnerId']);
        }
        if (\array_key_exists('startedAt', $data) && $data['startedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['startedAt']);
            if (false === $date) {
                if (is_string($data['startedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['startedAt'])) {
                    try {
                        $date = new \DateTime($data['startedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['startedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['startedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->startedAt = $date;
            unset($data['startedAt']);
        }
        elseif (\array_key_exists('startedAt', $data)) {
            $object->startedAt = null;
            unset($data['startedAt']);
        }
        if (\array_key_exists('versions', $data) && $data['versions'] !== null) {
            $values = [];
            foreach ($data['versions'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\VersionReport::class, 'json', $context);
            }
            $object->versions = $values;
            unset($data['versions']);
        }
        elseif (\array_key_exists('versions', $data)) {
            $object->versions = null;
            unset($data['versions']);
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
        if (null !== ($data->budget ?? null)) {
            $normalized = $this->normalizer->normalize($data->budget, 'json', $context);
            $dataArray['budget'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('capabilities', get_object_vars($data)) && null !== ($data->capabilities ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->capabilities, 'json', $context);
            $dataArray['capabilities'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (null !== ($data->pool ?? null)) {
            $dataArray['pool'] = $data->pool;
        }
        if (null !== ($data->revision ?? null)) {
            $dataArray['revision'] = $data->revision;
        }
        if (null !== ($data->runnerId ?? null)) {
            $dataArray['runnerId'] = $data->runnerId;
        }
        if (null !== ($data->startedAt ?? null)) {
            $dataArray['startedAt'] = $data->startedAt->format('000000' === $data->startedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->versions ?? null)) {
            $values = [];
            foreach ($data->versions as $value) {
                $normalized_2 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['versions'] = $values;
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
        return [\Logres\Generated\Model\Heartbeat::class => false];
    }
}