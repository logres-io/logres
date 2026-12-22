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
class PublishBinaryRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PublishBinaryRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PublishBinaryRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PublishBinaryRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PublishBinaryRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('channel', $data) && $data['channel'] !== null) {
            $object->channel = $data['channel'];
            unset($data['channel']);
        }
        elseif (\array_key_exists('channel', $data)) {
            $object->channel = null;
            unset($data['channel']);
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
        if (\array_key_exists('sha256', $data) && $data['sha256'] !== null) {
            $object->sha256 = $data['sha256'];
            unset($data['sha256']);
        }
        elseif (\array_key_exists('sha256', $data)) {
            $object->sha256 = null;
            unset($data['sha256']);
        }
        if (\array_key_exists('sourceCommit', $data) && $data['sourceCommit'] !== null) {
            $object->sourceCommit = $data['sourceCommit'];
            unset($data['sourceCommit']);
        }
        elseif (\array_key_exists('sourceCommit', $data)) {
            $object->sourceCommit = null;
            unset($data['sourceCommit']);
        }
        if (\array_key_exists('variant', $data) && $data['variant'] !== null) {
            $object->variant = $data['variant'];
            unset($data['variant']);
        }
        elseif (\array_key_exists('variant', $data)) {
            $object->variant = null;
            unset($data['variant']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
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
        if (null !== ($data->channel ?? null)) {
            $dataArray['channel'] = $data->channel;
        }
        if (array_key_exists('message', get_object_vars($data)) && null !== ($data->message ?? null)) {
            $dataArray['message'] = $data->message;
        }
        if (null !== ($data->platform ?? null)) {
            $dataArray['platform'] = $data->platform;
        }
        if (null !== ($data->sha256 ?? null)) {
            $dataArray['sha256'] = $data->sha256;
        }
        if (array_key_exists('sourceCommit', get_object_vars($data)) && null !== ($data->sourceCommit ?? null)) {
            $dataArray['sourceCommit'] = $data->sourceCommit;
        }
        if (null !== ($data->variant ?? null)) {
            $dataArray['variant'] = $data->variant;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\PublishBinaryRequest::class => false];
    }
}