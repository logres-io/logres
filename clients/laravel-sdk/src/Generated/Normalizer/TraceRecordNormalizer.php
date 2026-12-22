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
class TraceRecordNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\TraceRecord::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\TraceRecord::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\TraceRecord();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\TraceRecord::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->address = $data['address'];
            unset($data['address']);
        }
        elseif (\array_key_exists('address', $data)) {
            $object->address = null;
            unset($data['address']);
        }
        if (\array_key_exists('at', $data) && $data['at'] !== null) {
            $object->at = $data['at'];
            unset($data['at']);
        }
        elseif (\array_key_exists('at', $data)) {
            $object->at = null;
            unset($data['at']);
        }
        if (\array_key_exists('context', $data) && $data['context'] !== null) {
            $object->context = $data['context'];
            unset($data['context']);
        }
        elseif (\array_key_exists('context', $data)) {
            $object->context = null;
            unset($data['context']);
        }
        if (\array_key_exists('correlationId', $data) && $data['correlationId'] !== null) {
            $object->correlationId = $data['correlationId'];
            unset($data['correlationId']);
        }
        elseif (\array_key_exists('correlationId', $data)) {
            $object->correlationId = null;
            unset($data['correlationId']);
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
        if (\array_key_exists('invocationId', $data) && $data['invocationId'] !== null) {
            $object->invocationId = $data['invocationId'];
            unset($data['invocationId']);
        }
        elseif (\array_key_exists('invocationId', $data)) {
            $object->invocationId = null;
            unset($data['invocationId']);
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
        if (\array_key_exists('reference', $data) && $data['reference'] !== null) {
            $object->reference = $data['reference'];
            unset($data['reference']);
        }
        elseif (\array_key_exists('reference', $data)) {
            $object->reference = null;
            unset($data['reference']);
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->version = $data['version'];
            unset($data['version']);
        }
        elseif (\array_key_exists('version', $data)) {
            $object->version = null;
            unset($data['version']);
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
        if (null !== ($data->address ?? null)) {
            $dataArray['address'] = $data->address;
        }
        if (null !== ($data->at ?? null)) {
            $dataArray['at'] = $data->at;
        }
        if (null !== ($data->context ?? null)) {
            $dataArray['context'] = $data->context;
        }
        if (array_key_exists('correlationId', get_object_vars($data)) && null !== ($data->correlationId ?? null)) {
            $dataArray['correlationId'] = $data->correlationId;
        }
        if (array_key_exists('data', get_object_vars($data)) && null !== ($data->data ?? null)) {
            $dataArray['data'] = $data->data;
        }
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->invocationId ?? null)) {
            $dataArray['invocationId'] = $data->invocationId;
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
        if (array_key_exists('reference', get_object_vars($data)) && null !== ($data->reference ?? null)) {
            $dataArray['reference'] = $data->reference;
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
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
        return [\Logres\Generated\Model\TraceRecord::class => false];
    }
}