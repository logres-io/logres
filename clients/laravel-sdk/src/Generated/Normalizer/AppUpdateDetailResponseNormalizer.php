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
class AppUpdateDetailResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AppUpdateDetailResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AppUpdateDetailResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AppUpdateDetailResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AppUpdateDetailResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('hasExpoClient', $data) && \is_int($data['hasExpoClient'])) {
            $data['hasExpoClient'] = (bool) $data['hasExpoClient'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('assets', $data) && $data['assets'] !== null) {
            $values = [];
            foreach ($data['assets'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\AppUpdateAssetResponse::class, 'json', $context);
            }
            $object->assets = $values;
        }
        elseif (\array_key_exists('assets', $data)) {
            $object->assets = null;
        }
        if (\array_key_exists('hasExpoClient', $data) && $data['hasExpoClient'] !== null) {
            $object->hasExpoClient = $data['hasExpoClient'];
        }
        elseif (\array_key_exists('hasExpoClient', $data)) {
            $object->hasExpoClient = null;
        }
        if (\array_key_exists('totalBytes', $data) && $data['totalBytes'] !== null) {
            $object->totalBytes = $data['totalBytes'];
        }
        elseif (\array_key_exists('totalBytes', $data)) {
            $object->totalBytes = null;
        }
        if (\array_key_exists('update', $data) && $data['update'] !== null) {
            $object->update = $this->denormalizer->denormalize($data['update'], \Logres\Generated\Model\AppUpdateResponse::class, 'json', $context);
        }
        elseif (\array_key_exists('update', $data)) {
            $object->update = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->assets ?? null)) {
            $values = [];
            foreach ($data->assets as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['assets'] = $values;
        }
        if (null !== ($data->hasExpoClient ?? null)) {
            $dataArray['hasExpoClient'] = $data->hasExpoClient;
        }
        if (null !== ($data->totalBytes ?? null)) {
            $dataArray['totalBytes'] = $data->totalBytes;
        }
        if (null !== ($data->update ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->update, 'json', $context);
            $dataArray['update'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\AppUpdateDetailResponse::class => false];
    }
}