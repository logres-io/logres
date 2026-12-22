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
class FunctionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\_Function::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\_Function::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\_Function();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\_Function::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('warm', $data) && \is_int($data['warm'])) {
            $data['warm'] = (bool) $data['warm'];
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->address = $data['address'];
        }
        elseif (\array_key_exists('address', $data)) {
            $object->address = null;
        }
        if (\array_key_exists('applicationId', $data) && $data['applicationId'] !== null) {
            $object->applicationId = $data['applicationId'];
        }
        elseif (\array_key_exists('applicationId', $data)) {
            $object->applicationId = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('config', $data) && $data['config'] !== null) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['config'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->config = $values;
        }
        elseif (\array_key_exists('config', $data)) {
            $object->config = null;
        }
        if (\array_key_exists('db', $data) && $data['db'] !== null) {
            $values_1 = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['db'] as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $object->db = $values_1;
        }
        elseif (\array_key_exists('db', $data)) {
            $object->db = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('limits', $data) && $data['limits'] !== null) {
            $object->limits = $this->denormalizer->denormalize($data['limits'], \Logres\Generated\Model\Limits::class, 'json', $context);
        }
        elseif (\array_key_exists('limits', $data)) {
            $object->limits = null;
        }
        if (\array_key_exists('secrets', $data) && $data['secrets'] !== null) {
            $values_2 = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['secrets'] as $key_2 => $value_2) {
                $values_2[$key_2] = $value_2;
            }
            $object->secrets = $values_2;
        }
        elseif (\array_key_exists('secrets', $data)) {
            $object->secrets = null;
        }
        if (\array_key_exists('trace', $data) && $data['trace'] !== null) {
            $values_3 = [];
            foreach ($data['trace'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \Logres\Generated\Model\TraceState::class, 'json', $context);
            }
            $object->trace = $values_3;
        }
        elseif (\array_key_exists('trace', $data)) {
            $object->trace = null;
        }
        if (\array_key_exists('versions', $data) && $data['versions'] !== null) {
            $values_4 = [];
            foreach ($data['versions'] as $value_4) {
                $values_4[] = $this->denormalizer->denormalize($value_4, \Logres\Generated\Model\Version::class, 'json', $context);
            }
            $object->versions = $values_4;
        }
        elseif (\array_key_exists('versions', $data)) {
            $object->versions = null;
        }
        if (\array_key_exists('warm', $data) && $data['warm'] !== null) {
            $object->warm = $data['warm'];
        }
        elseif (\array_key_exists('warm', $data)) {
            $object->warm = null;
        }
        if (\array_key_exists('webhookSecret', $data) && $data['webhookSecret'] !== null) {
            $object->webhookSecret = $data['webhookSecret'];
        }
        elseif (\array_key_exists('webhookSecret', $data)) {
            $object->webhookSecret = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->address ?? null)) {
            $dataArray['address'] = $data->address;
        }
        if (null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('config', get_object_vars($data)) && null !== ($data->config ?? null)) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->config as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['config'] = $values;
        }
        if (array_key_exists('db', get_object_vars($data)) && null !== ($data->db ?? null)) {
            $values_1 = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->db as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $dataArray['db'] = $values_1;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->limits ?? null)) {
            $normalized = $this->normalizer->normalize($data->limits, 'json', $context);
            $dataArray['limits'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('secrets', get_object_vars($data)) && null !== ($data->secrets ?? null)) {
            $values_2 = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->secrets as $key_2 => $value_2) {
                $values_2[$key_2] = $value_2;
            }
            $dataArray['secrets'] = $values_2;
        }
        if (array_key_exists('trace', get_object_vars($data)) && null !== ($data->trace ?? null)) {
            $values_3 = [];
            foreach ($data->trace as $value_3) {
                $normalized_1 = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $context);
                $values_3[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['trace'] = $values_3;
        }
        if (null !== ($data->versions ?? null)) {
            $values_4 = [];
            foreach ($data->versions as $value_4) {
                $normalized_2 = $value_4 === null ? null : $this->normalizer->normalize($value_4, 'json', $context);
                $values_4[] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['versions'] = $values_4;
        }
        if (null !== ($data->warm ?? null)) {
            $dataArray['warm'] = $data->warm;
        }
        if (array_key_exists('webhookSecret', get_object_vars($data)) && null !== ($data->webhookSecret ?? null)) {
            $dataArray['webhookSecret'] = $data->webhookSecret;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\_Function::class => false];
    }
}