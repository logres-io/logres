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
class AppUpdateBranchResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AppUpdateBranchResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AppUpdateBranchResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AppUpdateBranchResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AppUpdateBranchResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('appKey', $data) && $data['appKey'] !== null) {
            $object->appKey = $data['appKey'];
        }
        elseif (\array_key_exists('appKey', $data)) {
            $object->appKey = null;
        }
        if (\array_key_exists('channel', $data) && $data['channel'] !== null) {
            $object->channel = $data['channel'];
        }
        elseif (\array_key_exists('channel', $data)) {
            $object->channel = null;
        }
        if (\array_key_exists('current', $data) && $data['current'] !== null) {
            $object->current = $this->denormalizer->denormalize($data['current'], \Logres\Generated\Model\AppUpdateResponse::class, 'json', $context);
        }
        elseif (\array_key_exists('current', $data)) {
            $object->current = null;
        }
        if (\array_key_exists('platform', $data) && $data['platform'] !== null) {
            $object->platform = $data['platform'];
        }
        elseif (\array_key_exists('platform', $data)) {
            $object->platform = null;
        }
        if (\array_key_exists('previous', $data) && $data['previous'] !== null) {
            $object->previous = $this->denormalizer->denormalize($data['previous'], \Logres\Generated\Model\AppUpdateResponse::class, 'json', $context);
        }
        elseif (\array_key_exists('previous', $data)) {
            $object->previous = null;
        }
        if (\array_key_exists('runtimeVersion', $data) && $data['runtimeVersion'] !== null) {
            $object->runtimeVersion = $data['runtimeVersion'];
        }
        elseif (\array_key_exists('runtimeVersion', $data)) {
            $object->runtimeVersion = null;
        }
        if (\array_key_exists('updateCount', $data) && $data['updateCount'] !== null) {
            $object->updateCount = $data['updateCount'];
        }
        elseif (\array_key_exists('updateCount', $data)) {
            $object->updateCount = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->appKey ?? null)) {
            $dataArray['appKey'] = $data->appKey;
        }
        if (null !== ($data->channel ?? null)) {
            $dataArray['channel'] = $data->channel;
        }
        if (null !== ($data->current ?? null)) {
            $normalized = $this->normalizer->normalize($data->current, 'json', $context);
            $dataArray['current'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->platform ?? null)) {
            $dataArray['platform'] = $data->platform;
        }
        if (array_key_exists('previous', get_object_vars($data)) && null !== ($data->previous ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->previous, 'json', $context);
            $dataArray['previous'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (null !== ($data->runtimeVersion ?? null)) {
            $dataArray['runtimeVersion'] = $data->runtimeVersion;
        }
        if (null !== ($data->updateCount ?? null)) {
            $dataArray['updateCount'] = $data->updateCount;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\AppUpdateBranchResponse::class => false];
    }
}