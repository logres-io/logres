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
class ReportRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ReportRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ReportRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ReportRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ReportRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('failures', $data) && $data['failures'] !== null) {
            $values = [];
            foreach ($data['failures'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\Failure::class, 'json', $context);
            }
            $object->failures = $values;
            unset($data['failures']);
        }
        elseif (\array_key_exists('failures', $data)) {
            $object->failures = null;
            unset($data['failures']);
        }
        if (\array_key_exists('metrics', $data) && $data['metrics'] !== null) {
            $values_1 = [];
            foreach ($data['metrics'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\ExchangeWindow::class, 'json', $context);
            }
            $object->metrics = $values_1;
            unset($data['metrics']);
        }
        elseif (\array_key_exists('metrics', $data)) {
            $object->metrics = null;
            unset($data['metrics']);
        }
        if (\array_key_exists('routes', $data) && $data['routes'] !== null) {
            $values_2 = [];
            foreach ($data['routes'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Logres\Generated\Model\RouteState::class, 'json', $context);
            }
            $object->routes = $values_2;
            unset($data['routes']);
        }
        elseif (\array_key_exists('routes', $data)) {
            $object->routes = null;
            unset($data['routes']);
        }
        if (\array_key_exists('runtimeId', $data) && $data['runtimeId'] !== null) {
            $object->runtimeId = $data['runtimeId'];
            unset($data['runtimeId']);
        }
        elseif (\array_key_exists('runtimeId', $data)) {
            $object->runtimeId = null;
            unset($data['runtimeId']);
        }
        if (\array_key_exists('tests', $data) && $data['tests'] !== null) {
            $values_3 = [];
            foreach ($data['tests'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \Logres\Generated\Model\TestAnswer::class, 'json', $context);
            }
            $object->tests = $values_3;
            unset($data['tests']);
        }
        elseif (\array_key_exists('tests', $data)) {
            $object->tests = null;
            unset($data['tests']);
        }
        foreach ($data as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_4;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('failures', get_object_vars($data)) && null !== ($data->failures ?? null)) {
            $values = [];
            foreach ($data->failures as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['failures'] = $values;
        }
        if (array_key_exists('metrics', get_object_vars($data)) && null !== ($data->metrics ?? null)) {
            $values_1 = [];
            foreach ($data->metrics as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['metrics'] = $values_1;
        }
        if (array_key_exists('routes', get_object_vars($data)) && null !== ($data->routes ?? null)) {
            $values_2 = [];
            foreach ($data->routes as $value_2) {
                $normalized_2 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['routes'] = $values_2;
        }
        if (null !== ($data->runtimeId ?? null)) {
            $dataArray['runtimeId'] = $data->runtimeId;
        }
        if (array_key_exists('tests', get_object_vars($data)) && null !== ($data->tests ?? null)) {
            $values_3 = [];
            foreach ($data->tests as $value_3) {
                $normalized_3 = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $context);
                $values_3[] = \is_iterable($normalized_3) ? new \Logres\Generated\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['tests'] = $values_3;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_4;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ReportRequest::class => false];
    }
}