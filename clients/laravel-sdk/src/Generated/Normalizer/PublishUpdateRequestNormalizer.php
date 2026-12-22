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
class PublishUpdateRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PublishUpdateRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PublishUpdateRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PublishUpdateRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PublishUpdateRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('requireBinary', $data) && \is_int($data['requireBinary'])) {
            $data['requireBinary'] = (bool) $data['requireBinary'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('appKey', $data) && $data['appKey'] !== null) {
            $object->appKey = $data['appKey'];
            unset($data['appKey']);
        }
        elseif (\array_key_exists('appKey', $data)) {
            $object->appKey = null;
            unset($data['appKey']);
        }
        if (\array_key_exists('applicationCode', $data) && $data['applicationCode'] !== null) {
            $object->applicationCode = $data['applicationCode'];
            unset($data['applicationCode']);
        }
        elseif (\array_key_exists('applicationCode', $data)) {
            $object->applicationCode = null;
            unset($data['applicationCode']);
        }
        if (\array_key_exists('assets', $data) && $data['assets'] !== null) {
            $values = [];
            foreach ($data['assets'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\PublishAssetRequest::class, 'json', $context);
            }
            $object->assets = $values;
            unset($data['assets']);
        }
        elseif (\array_key_exists('assets', $data)) {
            $object->assets = null;
            unset($data['assets']);
        }
        if (\array_key_exists('channel', $data) && $data['channel'] !== null) {
            $object->channel = $data['channel'];
            unset($data['channel']);
        }
        elseif (\array_key_exists('channel', $data)) {
            $object->channel = null;
            unset($data['channel']);
        }
        if (\array_key_exists('expoClient', $data) && $data['expoClient'] !== null) {
            $object->expoClient = $data['expoClient'];
            unset($data['expoClient']);
        }
        elseif (\array_key_exists('expoClient', $data)) {
            $object->expoClient = null;
            unset($data['expoClient']);
        }
        if (\array_key_exists('launchAsset', $data) && $data['launchAsset'] !== null) {
            $object->launchAsset = $this->denormalizer->denormalize($data['launchAsset'], \Logres\Generated\Model\PublishLaunchAssetRequest::class, 'json', $context);
            unset($data['launchAsset']);
        }
        elseif (\array_key_exists('launchAsset', $data)) {
            $object->launchAsset = null;
            unset($data['launchAsset']);
        }
        if (\array_key_exists('message', $data) && $data['message'] !== null) {
            $object->message = $data['message'];
            unset($data['message']);
        }
        elseif (\array_key_exists('message', $data)) {
            $object->message = null;
            unset($data['message']);
        }
        if (\array_key_exists('platform', $data) && $data['platform'] !== null) {
            $object->platform = $data['platform'];
            unset($data['platform']);
        }
        elseif (\array_key_exists('platform', $data)) {
            $object->platform = null;
            unset($data['platform']);
        }
        if (\array_key_exists('requireBinary', $data) && $data['requireBinary'] !== null) {
            $object->requireBinary = $data['requireBinary'];
            unset($data['requireBinary']);
        }
        elseif (\array_key_exists('requireBinary', $data)) {
            $object->requireBinary = null;
            unset($data['requireBinary']);
        }
        if (\array_key_exists('rolloutPercent', $data) && $data['rolloutPercent'] !== null) {
            $object->rolloutPercent = $data['rolloutPercent'];
            unset($data['rolloutPercent']);
        }
        elseif (\array_key_exists('rolloutPercent', $data)) {
            $object->rolloutPercent = null;
            unset($data['rolloutPercent']);
        }
        if (\array_key_exists('runtimeVersion', $data) && $data['runtimeVersion'] !== null) {
            $object->runtimeVersion = $data['runtimeVersion'];
            unset($data['runtimeVersion']);
        }
        elseif (\array_key_exists('runtimeVersion', $data)) {
            $object->runtimeVersion = null;
            unset($data['runtimeVersion']);
        }
        if (\array_key_exists('sourceCommit', $data) && $data['sourceCommit'] !== null) {
            $object->sourceCommit = $data['sourceCommit'];
            unset($data['sourceCommit']);
        }
        elseif (\array_key_exists('sourceCommit', $data)) {
            $object->sourceCommit = null;
            unset($data['sourceCommit']);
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
        if (null !== ($data->appKey ?? null)) {
            $dataArray['appKey'] = $data->appKey;
        }
        if (null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (null !== ($data->assets ?? null)) {
            $values = [];
            foreach ($data->assets as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['assets'] = $values;
        }
        if (null !== ($data->channel ?? null)) {
            $dataArray['channel'] = $data->channel;
        }
        if (array_key_exists('expoClient', get_object_vars($data)) && null !== ($data->expoClient ?? null)) {
            $dataArray['expoClient'] = $data->expoClient;
        }
        if (null !== ($data->launchAsset ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->launchAsset, 'json', $context);
            $dataArray['launchAsset'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('message', get_object_vars($data)) && null !== ($data->message ?? null)) {
            $dataArray['message'] = $data->message;
        }
        if (null !== ($data->platform ?? null)) {
            $dataArray['platform'] = $data->platform;
        }
        if (array_key_exists('requireBinary', get_object_vars($data)) && null !== ($data->requireBinary ?? null)) {
            $dataArray['requireBinary'] = $data->requireBinary;
        }
        if (array_key_exists('rolloutPercent', get_object_vars($data)) && null !== ($data->rolloutPercent ?? null)) {
            $dataArray['rolloutPercent'] = $data->rolloutPercent;
        }
        if (null !== ($data->runtimeVersion ?? null)) {
            $dataArray['runtimeVersion'] = $data->runtimeVersion;
        }
        if (array_key_exists('sourceCommit', get_object_vars($data)) && null !== ($data->sourceCommit ?? null)) {
            $dataArray['sourceCommit'] = $data->sourceCommit;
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
        return [\Logres\Generated\Model\PublishUpdateRequest::class => false];
    }
}