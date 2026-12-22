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
class IngestionTraceRecordResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\IngestionTraceRecordResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\IngestionTraceRecordResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\IngestionTraceRecordResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\IngestionTraceRecordResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('redacted', $data) && \is_int($data['redacted'])) {
            $data['redacted'] = (bool) $data['redacted'];
        }
        if (\array_key_exists('at', $data) && $data['at'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['at']);
            if (false === $date) {
                if (is_string($data['at']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['at'])) {
                    try {
                        $date = new \DateTime($data['at']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['at'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['at'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->at = $date;
        }
        elseif (\array_key_exists('at', $data)) {
            $object->at = null;
        }
        if (\array_key_exists('captureId', $data) && $data['captureId'] !== null) {
            $object->captureId = $data['captureId'];
        }
        elseif (\array_key_exists('captureId', $data)) {
            $object->captureId = null;
        }
        if (\array_key_exists('data', $data) && $data['data'] !== null) {
            $object->data = $data['data'];
        }
        elseif (\array_key_exists('data', $data)) {
            $object->data = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('kind', $data) && $data['kind'] !== null) {
            $object->kind = $data['kind'];
        }
        elseif (\array_key_exists('kind', $data)) {
            $object->kind = null;
        }
        if (\array_key_exists('level', $data) && $data['level'] !== null) {
            $object->level = $data['level'];
        }
        elseif (\array_key_exists('level', $data)) {
            $object->level = null;
        }
        if (\array_key_exists('message', $data) && $data['message'] !== null) {
            $object->message = $data['message'];
        }
        elseif (\array_key_exists('message', $data)) {
            $object->message = null;
        }
        if (\array_key_exists('redacted', $data) && $data['redacted'] !== null) {
            $object->redacted = $data['redacted'];
        }
        elseif (\array_key_exists('redacted', $data)) {
            $object->redacted = null;
        }
        if (\array_key_exists('runtimeId', $data) && $data['runtimeId'] !== null) {
            $object->runtimeId = $data['runtimeId'];
        }
        elseif (\array_key_exists('runtimeId', $data)) {
            $object->runtimeId = null;
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->version = $data['version'];
        }
        elseif (\array_key_exists('version', $data)) {
            $object->version = null;
        }
        if (\array_key_exists('windowId', $data) && $data['windowId'] !== null) {
            $object->windowId = $data['windowId'];
        }
        elseif (\array_key_exists('windowId', $data)) {
            $object->windowId = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->at ?? null)) {
            $dataArray['at'] = $data->at->format('000000' === $data->at->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->captureId ?? null)) {
            $dataArray['captureId'] = $data->captureId;
        }
        if (null !== ($data->data ?? null)) {
            $dataArray['data'] = $data->data;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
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
        if (array_key_exists('redacted', get_object_vars($data)) && null !== ($data->redacted ?? null)) {
            $dataArray['redacted'] = $data->redacted;
        }
        if (null !== ($data->runtimeId ?? null)) {
            $dataArray['runtimeId'] = $data->runtimeId;
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        if (null !== ($data->windowId ?? null)) {
            $dataArray['windowId'] = $data->windowId;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\IngestionTraceRecordResponse::class => false];
    }
}