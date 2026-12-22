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
class SyncOpenApiSpecResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SyncOpenApiSpecResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SyncOpenApiSpecResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SyncOpenApiSpecResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SyncOpenApiSpecResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('hasBreaking', $data) && \is_int($data['hasBreaking'])) {
            $data['hasBreaking'] = (bool) $data['hasBreaking'];
        }
        if (\array_key_exists('unchanged', $data) && \is_int($data['unchanged'])) {
            $data['unchanged'] = (bool) $data['unchanged'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('applicationCode', $data) && $data['applicationCode'] !== null) {
            $object->applicationCode = $data['applicationCode'];
        }
        elseif (\array_key_exists('applicationCode', $data)) {
            $object->applicationCode = null;
        }
        if (\array_key_exists('archivedPriorVersion', $data) && $data['archivedPriorVersion'] !== null) {
            $object->archivedPriorVersion = $data['archivedPriorVersion'];
        }
        elseif (\array_key_exists('archivedPriorVersion', $data)) {
            $object->archivedPriorVersion = null;
        }
        if (\array_key_exists('hasBreaking', $data) && $data['hasBreaking'] !== null) {
            $object->hasBreaking = $data['hasBreaking'];
        }
        elseif (\array_key_exists('hasBreaking', $data)) {
            $object->hasBreaking = null;
        }
        if (\array_key_exists('specId', $data) && $data['specId'] !== null) {
            $object->specId = $data['specId'];
        }
        elseif (\array_key_exists('specId', $data)) {
            $object->specId = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('unchanged', $data) && $data['unchanged'] !== null) {
            $object->unchanged = $data['unchanged'];
        }
        elseif (\array_key_exists('unchanged', $data)) {
            $object->unchanged = null;
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->version = $data['version'];
        }
        elseif (\array_key_exists('version', $data)) {
            $object->version = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (array_key_exists('archivedPriorVersion', get_object_vars($data)) && null !== ($data->archivedPriorVersion ?? null)) {
            $dataArray['archivedPriorVersion'] = $data->archivedPriorVersion;
        }
        if (null !== ($data->hasBreaking ?? null)) {
            $dataArray['hasBreaking'] = $data->hasBreaking;
        }
        if (null !== ($data->specId ?? null)) {
            $dataArray['specId'] = $data->specId;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (null !== ($data->unchanged ?? null)) {
            $dataArray['unchanged'] = $data->unchanged;
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SyncOpenApiSpecResponse::class => false];
    }
}