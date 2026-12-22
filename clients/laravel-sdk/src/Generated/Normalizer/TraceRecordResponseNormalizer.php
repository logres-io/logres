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
class TraceRecordResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\TraceRecordResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\TraceRecordResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\TraceRecordResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\TraceRecordResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('bodiesRedacted', $data) && \is_int($data['bodiesRedacted'])) {
            $data['bodiesRedacted'] = (bool) $data['bodiesRedacted'];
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
        if (\array_key_exists('bodiesRedacted', $data) && $data['bodiesRedacted'] !== null) {
            $object->bodiesRedacted = $data['bodiesRedacted'];
        }
        elseif (\array_key_exists('bodiesRedacted', $data)) {
            $object->bodiesRedacted = null;
        }
        if (\array_key_exists('context', $data) && $data['context'] !== null) {
            $object->context = $data['context'];
        }
        elseif (\array_key_exists('context', $data)) {
            $object->context = null;
        }
        if (\array_key_exists('correlationId', $data) && $data['correlationId'] !== null) {
            $object->correlationId = $data['correlationId'];
        }
        elseif (\array_key_exists('correlationId', $data)) {
            $object->correlationId = null;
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
        if (\array_key_exists('invocationId', $data) && $data['invocationId'] !== null) {
            $object->invocationId = $data['invocationId'];
        }
        elseif (\array_key_exists('invocationId', $data)) {
            $object->invocationId = null;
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
        if (\array_key_exists('reference', $data) && $data['reference'] !== null) {
            $object->reference = $data['reference'];
        }
        elseif (\array_key_exists('reference', $data)) {
            $object->reference = null;
        }
        if (\array_key_exists('runnerId', $data) && $data['runnerId'] !== null) {
            $object->runnerId = $data['runnerId'];
        }
        elseif (\array_key_exists('runnerId', $data)) {
            $object->runnerId = null;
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
        if (null !== ($data->at ?? null)) {
            $dataArray['at'] = $data->at->format('000000' === $data->at->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('bodiesRedacted', get_object_vars($data)) && null !== ($data->bodiesRedacted ?? null)) {
            $dataArray['bodiesRedacted'] = $data->bodiesRedacted;
        }
        if (null !== ($data->context ?? null)) {
            $dataArray['context'] = $data->context;
        }
        if (array_key_exists('correlationId', get_object_vars($data))) {
            if (null !== $data->correlationId) {
                $dataArray['correlationId'] = $data->correlationId;
            } else {
                $dataArray['correlationId'] = null;
            }
        }
        if (null !== ($data->data ?? null)) {
            $dataArray['data'] = $data->data;
        }
        if (null !== ($data->id ?? null)) {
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
        if (array_key_exists('redacted', get_object_vars($data)) && null !== ($data->redacted ?? null)) {
            $dataArray['redacted'] = $data->redacted;
        }
        if (array_key_exists('reference', get_object_vars($data))) {
            if (null !== $data->reference) {
                $dataArray['reference'] = $data->reference;
            } else {
                $dataArray['reference'] = null;
            }
        }
        if (array_key_exists('runnerId', get_object_vars($data))) {
            if (null !== $data->runnerId) {
                $dataArray['runnerId'] = $data->runnerId;
            } else {
                $dataArray['runnerId'] = null;
            }
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\TraceRecordResponse::class => false];
    }
}