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
class SyncFlagsResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SyncFlagsResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SyncFlagsResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SyncFlagsResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SyncFlagsResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('applicationCode', $data) && $data['applicationCode'] !== null) {
            $object->applicationCode = $data['applicationCode'];
        }
        elseif (\array_key_exists('applicationCode', $data)) {
            $object->applicationCode = null;
        }
        if (\array_key_exists('created', $data) && $data['created'] !== null) {
            $object->created = $data['created'];
        }
        elseif (\array_key_exists('created', $data)) {
            $object->created = null;
        }
        if (\array_key_exists('orphaned', $data) && $data['orphaned'] !== null) {
            $object->orphaned = $data['orphaned'];
        }
        elseif (\array_key_exists('orphaned', $data)) {
            $object->orphaned = null;
        }
        if (\array_key_exists('revision', $data) && $data['revision'] !== null) {
            $object->revision = $data['revision'];
        }
        elseif (\array_key_exists('revision', $data)) {
            $object->revision = null;
        }
        if (\array_key_exists('syncedKeys', $data) && $data['syncedKeys'] !== null) {
            $values = [];
            foreach ($data['syncedKeys'] as $value) {
                $values[] = $value;
            }
            $object->syncedKeys = $values;
        }
        elseif (\array_key_exists('syncedKeys', $data)) {
            $object->syncedKeys = null;
        }
        if (\array_key_exists('updated', $data) && $data['updated'] !== null) {
            $object->updated = $data['updated'];
        }
        elseif (\array_key_exists('updated', $data)) {
            $object->updated = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (null !== ($data->created ?? null)) {
            $dataArray['created'] = $data->created;
        }
        if (null !== ($data->orphaned ?? null)) {
            $dataArray['orphaned'] = $data->orphaned;
        }
        if (null !== ($data->revision ?? null)) {
            $dataArray['revision'] = $data->revision;
        }
        if (null !== ($data->syncedKeys ?? null)) {
            $values = [];
            foreach ($data->syncedKeys as $value) {
                $values[] = $value;
            }
            $dataArray['syncedKeys'] = $values;
        }
        if (null !== ($data->updated ?? null)) {
            $dataArray['updated'] = $data->updated;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SyncFlagsResponse::class => false];
    }
}