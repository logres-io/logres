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
class FieldWorkerResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldWorkerResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldWorkerResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldWorkerResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldWorkerResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('canImpersonate', $data) && \is_int($data['canImpersonate'])) {
            $data['canImpersonate'] = (bool) $data['canImpersonate'];
        }
        if (\array_key_exists('created', $data) && \is_int($data['created'])) {
            $data['created'] = (bool) $data['created'];
        }
        if (\array_key_exists('hardLocked', $data) && \is_int($data['hardLocked'])) {
            $data['hardLocked'] = (bool) $data['hardLocked'];
        }
        if (\array_key_exists('hasPin', $data) && \is_int($data['hasPin'])) {
            $data['hasPin'] = (bool) $data['hasPin'];
        }
        if (\array_key_exists('isShared', $data) && \is_int($data['isShared'])) {
            $data['isShared'] = (bool) $data['isShared'];
        }
        if (\array_key_exists('isTest', $data) && \is_int($data['isTest'])) {
            $data['isTest'] = (bool) $data['isTest'];
        }
        if (\array_key_exists('locked', $data) && \is_int($data['locked'])) {
            $data['locked'] = (bool) $data['locked'];
        }
        if (\array_key_exists('pinChangeRequired', $data) && \is_int($data['pinChangeRequired'])) {
            $data['pinChangeRequired'] = (bool) $data['pinChangeRequired'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('apps', $data) && $data['apps'] !== null) {
            $values = [];
            foreach ($data['apps'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\FieldWorkerAppRef::class, 'json', $context);
            }
            $object->apps = $values;
        }
        elseif (\array_key_exists('apps', $data)) {
            $object->apps = null;
        }
        if (\array_key_exists('badge', $data) && $data['badge'] !== null) {
            $object->badge = $this->denormalizer->denormalize($data['badge'], \Logres\Generated\Model\FieldWorkerBadgeRef::class, 'json', $context);
        }
        elseif (\array_key_exists('badge', $data)) {
            $object->badge = null;
        }
        if (\array_key_exists('canImpersonate', $data) && $data['canImpersonate'] !== null) {
            $object->canImpersonate = $data['canImpersonate'];
        }
        elseif (\array_key_exists('canImpersonate', $data)) {
            $object->canImpersonate = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('created', $data) && $data['created'] !== null) {
            $object->created = $data['created'];
        }
        elseif (\array_key_exists('created', $data)) {
            $object->created = null;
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
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->email = $data['email'];
        }
        elseif (\array_key_exists('email', $data)) {
            $object->email = null;
        }
        if (\array_key_exists('failedSinceSuccess', $data) && $data['failedSinceSuccess'] !== null) {
            $object->failedSinceSuccess = $data['failedSinceSuccess'];
        }
        elseif (\array_key_exists('failedSinceSuccess', $data)) {
            $object->failedSinceSuccess = null;
        }
        if (\array_key_exists('hardLocked', $data) && $data['hardLocked'] !== null) {
            $object->hardLocked = $data['hardLocked'];
        }
        elseif (\array_key_exists('hardLocked', $data)) {
            $object->hardLocked = null;
        }
        if (\array_key_exists('hasPin', $data) && $data['hasPin'] !== null) {
            $object->hasPin = $data['hasPin'];
        }
        elseif (\array_key_exists('hasPin', $data)) {
            $object->hasPin = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('isShared', $data) && $data['isShared'] !== null) {
            $object->isShared = $data['isShared'];
        }
        elseif (\array_key_exists('isShared', $data)) {
            $object->isShared = null;
        }
        if (\array_key_exists('isTest', $data) && $data['isTest'] !== null) {
            $object->isTest = $data['isTest'];
        }
        elseif (\array_key_exists('isTest', $data)) {
            $object->isTest = null;
        }
        if (\array_key_exists('lastLoginAt', $data) && $data['lastLoginAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastLoginAt']);
            if (false === $date_1) {
                if (is_string($data['lastLoginAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastLoginAt'])) {
                    try {
                        $date_1 = new \DateTime($data['lastLoginAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastLoginAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastLoginAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastLoginAt = $date_1;
        }
        elseif (\array_key_exists('lastLoginAt', $data)) {
            $object->lastLoginAt = null;
        }
        if (\array_key_exists('linkedPrincipal', $data) && $data['linkedPrincipal'] !== null) {
            $object->linkedPrincipal = $this->denormalizer->denormalize($data['linkedPrincipal'], \Logres\Generated\Model\FieldLinkedPrincipalRef::class, 'json', $context);
        }
        elseif (\array_key_exists('linkedPrincipal', $data)) {
            $object->linkedPrincipal = null;
        }
        if (\array_key_exists('locked', $data) && $data['locked'] !== null) {
            $object->locked = $data['locked'];
        }
        elseif (\array_key_exists('locked', $data)) {
            $object->locked = null;
        }
        if (\array_key_exists('lockedUntil', $data) && $data['lockedUntil'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lockedUntil']);
            if (false === $date_2) {
                if (is_string($data['lockedUntil']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lockedUntil'])) {
                    try {
                        $date_2 = new \DateTime($data['lockedUntil']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lockedUntil'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lockedUntil'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lockedUntil = $date_2;
        }
        elseif (\array_key_exists('lockedUntil', $data)) {
            $object->lockedUntil = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('phone', $data) && $data['phone'] !== null) {
            $object->phone = $data['phone'];
        }
        elseif (\array_key_exists('phone', $data)) {
            $object->phone = null;
        }
        if (\array_key_exists('photo', $data) && $data['photo'] !== null) {
            $object->photo = $this->denormalizer->denormalize($data['photo'], \Logres\Generated\Model\FieldWorkerPhoto::class, 'json', $context);
        }
        elseif (\array_key_exists('photo', $data)) {
            $object->photo = null;
        }
        if (\array_key_exists('pinChangeRequired', $data) && $data['pinChangeRequired'] !== null) {
            $object->pinChangeRequired = $data['pinChangeRequired'];
        }
        elseif (\array_key_exists('pinChangeRequired', $data)) {
            $object->pinChangeRequired = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_3) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_3 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_3;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        if (\array_key_exists('workerCode', $data) && $data['workerCode'] !== null) {
            $object->workerCode = $data['workerCode'];
        }
        elseif (\array_key_exists('workerCode', $data)) {
            $object->workerCode = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->apps ?? null)) {
            $values = [];
            foreach ($data->apps as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['apps'] = $values;
        }
        if (null !== ($data->badge ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->badge, 'json', $context);
            $dataArray['badge'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (null !== ($data->canImpersonate ?? null)) {
            $dataArray['canImpersonate'] = $data->canImpersonate;
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('created', get_object_vars($data)) && null !== ($data->created ?? null)) {
            $dataArray['created'] = $data->created;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('email', get_object_vars($data)) && null !== ($data->email ?? null)) {
            $dataArray['email'] = $data->email;
        }
        if (null !== ($data->failedSinceSuccess ?? null)) {
            $dataArray['failedSinceSuccess'] = $data->failedSinceSuccess;
        }
        if (null !== ($data->hardLocked ?? null)) {
            $dataArray['hardLocked'] = $data->hardLocked;
        }
        if (null !== ($data->hasPin ?? null)) {
            $dataArray['hasPin'] = $data->hasPin;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->isShared ?? null)) {
            $dataArray['isShared'] = $data->isShared;
        }
        if (null !== ($data->isTest ?? null)) {
            $dataArray['isTest'] = $data->isTest;
        }
        if (array_key_exists('lastLoginAt', get_object_vars($data)) && null !== ($data->lastLoginAt ?? null)) {
            $dataArray['lastLoginAt'] = $data->lastLoginAt->format('000000' === $data->lastLoginAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->linkedPrincipal ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->linkedPrincipal, 'json', $context);
            $dataArray['linkedPrincipal'] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (null !== ($data->locked ?? null)) {
            $dataArray['locked'] = $data->locked;
        }
        if (array_key_exists('lockedUntil', get_object_vars($data)) && null !== ($data->lockedUntil ?? null)) {
            $dataArray['lockedUntil'] = $data->lockedUntil->format('000000' === $data->lockedUntil->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('phone', get_object_vars($data)) && null !== ($data->phone ?? null)) {
            $dataArray['phone'] = $data->phone;
        }
        if (null !== ($data->photo ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->photo, 'json', $context);
            $dataArray['photo'] = \is_iterable($normalized_3) ? new \Logres\Generated\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (null !== ($data->pinChangeRequired ?? null)) {
            $dataArray['pinChangeRequired'] = $data->pinChangeRequired;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->workerCode ?? null)) {
            $dataArray['workerCode'] = $data->workerCode;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldWorkerResponse::class => false];
    }
}