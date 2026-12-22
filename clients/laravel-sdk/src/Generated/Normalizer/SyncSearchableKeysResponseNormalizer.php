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
class SyncSearchableKeysResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SyncSearchableKeysResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SyncSearchableKeysResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SyncSearchableKeysResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SyncSearchableKeysResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('deleted', $data) && $data['deleted'] !== null) {
            $object->deleted = $data['deleted'];
        }
        elseif (\array_key_exists('deleted', $data)) {
            $object->deleted = null;
        }
        if (\array_key_exists('syncedCodes', $data) && $data['syncedCodes'] !== null) {
            $values = [];
            foreach ($data['syncedCodes'] as $value) {
                $values[] = $value;
            }
            $object->syncedCodes = $values;
        }
        elseif (\array_key_exists('syncedCodes', $data)) {
            $object->syncedCodes = null;
        }
        if (\array_key_exists('unchanged', $data) && $data['unchanged'] !== null) {
            $object->unchanged = $data['unchanged'];
        }
        elseif (\array_key_exists('unchanged', $data)) {
            $object->unchanged = null;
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
        if (null !== ($data->deleted ?? null)) {
            $dataArray['deleted'] = $data->deleted;
        }
        if (null !== ($data->syncedCodes ?? null)) {
            $values = [];
            foreach ($data->syncedCodes as $value) {
                $values[] = $value;
            }
            $dataArray['syncedCodes'] = $values;
        }
        if (null !== ($data->unchanged ?? null)) {
            $dataArray['unchanged'] = $data->unchanged;
        }
        if (null !== ($data->updated ?? null)) {
            $dataArray['updated'] = $data->updated;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SyncSearchableKeysResponse::class => false];
    }
}