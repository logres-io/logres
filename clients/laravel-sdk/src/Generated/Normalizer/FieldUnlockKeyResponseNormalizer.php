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
class FieldUnlockKeyResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldUnlockKeyResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldUnlockKeyResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldUnlockKeyResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldUnlockKeyResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('attestation', $data) && $data['attestation'] !== null) {
            $object->attestation = $this->denormalizer->denormalize($data['attestation'], \Logres\Generated\Model\FieldUnlockKeyAttestation::class, 'json', $context);
        }
        elseif (\array_key_exists('attestation', $data)) {
            $object->attestation = null;
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date;
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
        }
        if (\array_key_exists('deviceId', $data) && $data['deviceId'] !== null) {
            $object->deviceId = $data['deviceId'];
        }
        elseif (\array_key_exists('deviceId', $data)) {
            $object->deviceId = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('lastUsedAt', $data) && $data['lastUsedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastUsedAt']);
            if (false === $date_1) {
                if (is_string($data['lastUsedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastUsedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['lastUsedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastUsedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastUsedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastUsedAt = $date_1;
        }
        elseif (\array_key_exists('lastUsedAt', $data)) {
            $object->lastUsedAt = null;
        }
        if (\array_key_exists('liveSessions', $data) && $data['liveSessions'] !== null) {
            $object->liveSessions = $data['liveSessions'];
        }
        elseif (\array_key_exists('liveSessions', $data)) {
            $object->liveSessions = null;
        }
        if (\array_key_exists('pinRequiredBy', $data) && $data['pinRequiredBy'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['pinRequiredBy']);
            if (false === $date_2) {
                if (is_string($data['pinRequiredBy']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['pinRequiredBy'])) {
                    try {
                        $date_2 = new \DateTime($data['pinRequiredBy']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['pinRequiredBy'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['pinRequiredBy'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->pinRequiredBy = $date_2;
        }
        elseif (\array_key_exists('pinRequiredBy', $data)) {
            $object->pinRequiredBy = null;
        }
        if (\array_key_exists('pinVerifiedAt', $data) && $data['pinVerifiedAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['pinVerifiedAt']);
            if (false === $date_3) {
                if (is_string($data['pinVerifiedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['pinVerifiedAt'])) {
                    try {
                        $date_3 = new \DateTime($data['pinVerifiedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['pinVerifiedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['pinVerifiedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->pinVerifiedAt = $date_3;
        }
        elseif (\array_key_exists('pinVerifiedAt', $data)) {
            $object->pinVerifiedAt = null;
        }
        if (\array_key_exists('revokedAt', $data) && $data['revokedAt'] !== null) {
            $date_4 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['revokedAt']);
            if (false === $date_4) {
                if (is_string($data['revokedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['revokedAt'])) {
                    try {
                        $date_4 = new \DateTime($data['revokedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['revokedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['revokedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->revokedAt = $date_4;
        }
        elseif (\array_key_exists('revokedAt', $data)) {
            $object->revokedAt = null;
        }
        if (\array_key_exists('revokedBy', $data) && $data['revokedBy'] !== null) {
            $object->revokedBy = $data['revokedBy'];
        }
        elseif (\array_key_exists('revokedBy', $data)) {
            $object->revokedBy = null;
        }
        if (\array_key_exists('revokedReason', $data) && $data['revokedReason'] !== null) {
            $object->revokedReason = $data['revokedReason'];
        }
        elseif (\array_key_exists('revokedReason', $data)) {
            $object->revokedReason = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('workerId', $data) && $data['workerId'] !== null) {
            $object->workerId = $data['workerId'];
        }
        elseif (\array_key_exists('workerId', $data)) {
            $object->workerId = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->attestation ?? null)) {
            $normalized = $this->normalizer->normalize($data->attestation, 'json', $context);
            $dataArray['attestation'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->deviceId ?? null)) {
            $dataArray['deviceId'] = $data->deviceId;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('lastUsedAt', get_object_vars($data)) && null !== ($data->lastUsedAt ?? null)) {
            $dataArray['lastUsedAt'] = $data->lastUsedAt->format('000000' === $data->lastUsedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->liveSessions ?? null)) {
            $dataArray['liveSessions'] = $data->liveSessions;
        }
        if (array_key_exists('pinRequiredBy', get_object_vars($data)) && null !== ($data->pinRequiredBy ?? null)) {
            $dataArray['pinRequiredBy'] = $data->pinRequiredBy->format('000000' === $data->pinRequiredBy->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->pinVerifiedAt ?? null)) {
            $dataArray['pinVerifiedAt'] = $data->pinVerifiedAt->format('000000' === $data->pinVerifiedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('revokedAt', get_object_vars($data)) && null !== ($data->revokedAt ?? null)) {
            $dataArray['revokedAt'] = $data->revokedAt->format('000000' === $data->revokedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('revokedBy', get_object_vars($data)) && null !== ($data->revokedBy ?? null)) {
            $dataArray['revokedBy'] = $data->revokedBy;
        }
        if (array_key_exists('revokedReason', get_object_vars($data)) && null !== ($data->revokedReason ?? null)) {
            $dataArray['revokedReason'] = $data->revokedReason;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (null !== ($data->workerId ?? null)) {
            $dataArray['workerId'] = $data->workerId;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldUnlockKeyResponse::class => false];
    }
}