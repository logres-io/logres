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
class IngestionTraceRecordNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\IngestionTraceRecord::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\IngestionTraceRecord::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\IngestionTraceRecord();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\IngestionTraceRecord::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('at', $data) && $data['at'] !== null) {
            $object->at = $data['at'];
            unset($data['at']);
        }
        elseif (\array_key_exists('at', $data)) {
            $object->at = null;
            unset($data['at']);
        }
        if (\array_key_exists('captureId', $data) && $data['captureId'] !== null) {
            $object->captureId = $data['captureId'];
            unset($data['captureId']);
        }
        elseif (\array_key_exists('captureId', $data)) {
            $object->captureId = null;
            unset($data['captureId']);
        }
        if (\array_key_exists('data', $data) && $data['data'] !== null) {
            $object->data = $data['data'];
            unset($data['data']);
        }
        elseif (\array_key_exists('data', $data)) {
            $object->data = null;
            unset($data['data']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('ingestionId', $data) && $data['ingestionId'] !== null) {
            $object->ingestionId = $data['ingestionId'];
            unset($data['ingestionId']);
        }
        elseif (\array_key_exists('ingestionId', $data)) {
            $object->ingestionId = null;
            unset($data['ingestionId']);
        }
        if (\array_key_exists('kind', $data) && $data['kind'] !== null) {
            $object->kind = $data['kind'];
            unset($data['kind']);
        }
        elseif (\array_key_exists('kind', $data)) {
            $object->kind = null;
            unset($data['kind']);
        }
        if (\array_key_exists('level', $data) && $data['level'] !== null) {
            $object->level = $data['level'];
            unset($data['level']);
        }
        elseif (\array_key_exists('level', $data)) {
            $object->level = null;
            unset($data['level']);
        }
        if (\array_key_exists('message', $data) && $data['message'] !== null) {
            $object->message = $data['message'];
            unset($data['message']);
        }
        elseif (\array_key_exists('message', $data)) {
            $object->message = null;
            unset($data['message']);
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->version = $data['version'];
            unset($data['version']);
        }
        elseif (\array_key_exists('version', $data)) {
            $object->version = null;
            unset($data['version']);
        }
        if (\array_key_exists('windowId', $data) && $data['windowId'] !== null) {
            $object->windowId = $data['windowId'];
            unset($data['windowId']);
        }
        elseif (\array_key_exists('windowId', $data)) {
            $object->windowId = null;
            unset($data['windowId']);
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
        if (null !== ($data->at ?? null)) {
            $dataArray['at'] = $data->at;
        }
        if (null !== ($data->captureId ?? null)) {
            $dataArray['captureId'] = $data->captureId;
        }
        if (array_key_exists('data', get_object_vars($data)) && null !== ($data->data ?? null)) {
            $dataArray['data'] = $data->data;
        }
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->ingestionId ?? null)) {
            $dataArray['ingestionId'] = $data->ingestionId;
        }
        if (null !== ($data->kind ?? null)) {
            $dataArray['kind'] = $data->kind;
        }
        if (null !== ($data->level ?? null)) {
            $dataArray['level'] = $data->level;
        }
        if (null !== ($data->message ?? null)) {
            $dataArray['message'] = $data->message;
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        if (null !== ($data->windowId ?? null)) {
            $dataArray['windowId'] = $data->windowId;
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
        return [\Logres\Generated\Model\IngestionTraceRecord::class => false];
    }
}