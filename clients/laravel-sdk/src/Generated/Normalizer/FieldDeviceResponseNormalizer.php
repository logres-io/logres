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
class FieldDeviceResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldDeviceResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldDeviceResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldDeviceResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldDeviceResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('activeSessions', $data) && $data['activeSessions'] !== null) {
            $object->activeSessions = $data['activeSessions'];
        }
        elseif (\array_key_exists('activeSessions', $data)) {
            $object->activeSessions = null;
        }
        if (\array_key_exists('apps', $data) && $data['apps'] !== null) {
            $values = [];
            foreach ($data['apps'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\FieldAppRef::class, 'json', $context);
            }
            $object->apps = $values;
        }
        elseif (\array_key_exists('apps', $data)) {
            $object->apps = null;
        }
        if (\array_key_exists('assignedWorkerId', $data) && $data['assignedWorkerId'] !== null) {
            $object->assignedWorkerId = $data['assignedWorkerId'];
        }
        elseif (\array_key_exists('assignedWorkerId', $data)) {
            $object->assignedWorkerId = null;
        }
        if (\array_key_exists('attestationLevel', $data) && $data['attestationLevel'] !== null) {
            $object->attestationLevel = $data['attestationLevel'];
        }
        elseif (\array_key_exists('attestationLevel', $data)) {
            $object->attestationLevel = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('enrolledAt', $data) && $data['enrolledAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['enrolledAt']);
            if (false === $date) {
                if (is_string($data['enrolledAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['enrolledAt'])) {
                    try {
                        $date = new \DateTime($data['enrolledAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['enrolledAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['enrolledAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->enrolledAt = $date;
        }
        elseif (\array_key_exists('enrolledAt', $data)) {
            $object->enrolledAt = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('jkt', $data) && $data['jkt'] !== null) {
            $object->jkt = $data['jkt'];
        }
        elseif (\array_key_exists('jkt', $data)) {
            $object->jkt = null;
        }
        if (\array_key_exists('label', $data) && $data['label'] !== null) {
            $object->label = $data['label'];
        }
        elseif (\array_key_exists('label', $data)) {
            $object->label = null;
        }
        if (\array_key_exists('lastSeenAt', $data) && $data['lastSeenAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastSeenAt']);
            if (false === $date_1) {
                if (is_string($data['lastSeenAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastSeenAt'])) {
                    try {
                        $date_1 = new \DateTime($data['lastSeenAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastSeenAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastSeenAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastSeenAt = $date_1;
        }
        elseif (\array_key_exists('lastSeenAt', $data)) {
            $object->lastSeenAt = null;
        }
        if (\array_key_exists('mode', $data) && $data['mode'] !== null) {
            $object->mode = $data['mode'];
        }
        elseif (\array_key_exists('mode', $data)) {
            $object->mode = null;
        }
        if (\array_key_exists('model', $data) && $data['model'] !== null) {
            $object->model = $data['model'];
        }
        elseif (\array_key_exists('model', $data)) {
            $object->model = null;
        }
        if (\array_key_exists('platform', $data) && $data['platform'] !== null) {
            $object->platform = $data['platform'];
        }
        elseif (\array_key_exists('platform', $data)) {
            $object->platform = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('unlockKey', $data) && $data['unlockKey'] !== null) {
            $object->unlockKey = $this->denormalizer->denormalize($data['unlockKey'], \Logres\Generated\Model\FieldUnlockKeyResponse::class, 'json', $context);
        }
        elseif (\array_key_exists('unlockKey', $data)) {
            $object->unlockKey = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->activeSessions ?? null)) {
            $dataArray['activeSessions'] = $data->activeSessions;
        }
        if (null !== ($data->apps ?? null)) {
            $values = [];
            foreach ($data->apps as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['apps'] = $values;
        }
        if (array_key_exists('assignedWorkerId', get_object_vars($data)) && null !== ($data->assignedWorkerId ?? null)) {
            $dataArray['assignedWorkerId'] = $data->assignedWorkerId;
        }
        if (null !== ($data->attestationLevel ?? null)) {
            $dataArray['attestationLevel'] = $data->attestationLevel;
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->enrolledAt ?? null)) {
            $dataArray['enrolledAt'] = $data->enrolledAt->format('000000' === $data->enrolledAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->jkt ?? null)) {
            $dataArray['jkt'] = $data->jkt;
        }
        if (array_key_exists('label', get_object_vars($data)) && null !== ($data->label ?? null)) {
            $dataArray['label'] = $data->label;
        }
        if (array_key_exists('lastSeenAt', get_object_vars($data)) && null !== ($data->lastSeenAt ?? null)) {
            $dataArray['lastSeenAt'] = $data->lastSeenAt->format('000000' === $data->lastSeenAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->mode ?? null)) {
            $dataArray['mode'] = $data->mode;
        }
        if (array_key_exists('model', get_object_vars($data)) && null !== ($data->model ?? null)) {
            $dataArray['model'] = $data->model;
        }
        if (array_key_exists('platform', get_object_vars($data)) && null !== ($data->platform ?? null)) {
            $dataArray['platform'] = $data->platform;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (null !== ($data->unlockKey ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->unlockKey, 'json', $context);
            $dataArray['unlockKey'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldDeviceResponse::class => false];
    }
}