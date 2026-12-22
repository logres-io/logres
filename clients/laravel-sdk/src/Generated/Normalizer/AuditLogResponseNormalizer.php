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
class AuditLogResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AuditLogResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AuditLogResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AuditLogResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AuditLogResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('applicationId', $data) && $data['applicationId'] !== null) {
            $object->applicationId = $data['applicationId'];
        }
        elseif (\array_key_exists('applicationId', $data)) {
            $object->applicationId = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('entityId', $data) && $data['entityId'] !== null) {
            $object->entityId = $data['entityId'];
        }
        elseif (\array_key_exists('entityId', $data)) {
            $object->entityId = null;
        }
        if (\array_key_exists('entityType', $data) && $data['entityType'] !== null) {
            $object->entityType = $data['entityType'];
        }
        elseif (\array_key_exists('entityType', $data)) {
            $object->entityType = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('operation', $data) && $data['operation'] !== null) {
            $object->operation = $data['operation'];
        }
        elseif (\array_key_exists('operation', $data)) {
            $object->operation = null;
        }
        if (\array_key_exists('operationJson', $data) && $data['operationJson'] !== null) {
            $object->operationJson = $data['operationJson'];
        }
        elseif (\array_key_exists('operationJson', $data)) {
            $object->operationJson = null;
        }
        if (\array_key_exists('performedAt', $data) && $data['performedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['performedAt']);
            if (false === $date) {
                if (is_string($data['performedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['performedAt'])) {
                    try {
                        $date = new \DateTime($data['performedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['performedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['performedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->performedAt = $date;
        }
        elseif (\array_key_exists('performedAt', $data)) {
            $object->performedAt = null;
        }
        if (\array_key_exists('principalId', $data) && $data['principalId'] !== null) {
            $object->principalId = $data['principalId'];
        }
        elseif (\array_key_exists('principalId', $data)) {
            $object->principalId = null;
        }
        if (\array_key_exists('principalName', $data) && $data['principalName'] !== null) {
            $object->principalName = $data['principalName'];
        }
        elseif (\array_key_exists('principalName', $data)) {
            $object->principalName = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('applicationId', get_object_vars($data)) && null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->entityId ?? null)) {
            $dataArray['entityId'] = $data->entityId;
        }
        if (null !== ($data->entityType ?? null)) {
            $dataArray['entityType'] = $data->entityType;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->operation ?? null)) {
            $dataArray['operation'] = $data->operation;
        }
        if (array_key_exists('operationJson', get_object_vars($data)) && null !== ($data->operationJson ?? null)) {
            $dataArray['operationJson'] = $data->operationJson;
        }
        if (null !== ($data->performedAt ?? null)) {
            $dataArray['performedAt'] = $data->performedAt->format('000000' === $data->performedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('principalId', get_object_vars($data)) && null !== ($data->principalId ?? null)) {
            $dataArray['principalId'] = $data->principalId;
        }
        if (array_key_exists('principalName', get_object_vars($data)) && null !== ($data->principalName ?? null)) {
            $dataArray['principalName'] = $data->principalName;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\AuditLogResponse::class => false];
    }
}