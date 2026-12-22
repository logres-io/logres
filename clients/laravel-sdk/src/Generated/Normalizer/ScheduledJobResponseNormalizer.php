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
class ScheduledJobResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ScheduledJobResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ScheduledJobResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ScheduledJobResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ScheduledJobResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('concurrent', $data) && \is_int($data['concurrent'])) {
            $data['concurrent'] = (bool) $data['concurrent'];
        }
        if (\array_key_exists('hasActiveInstance', $data) && \is_int($data['hasActiveInstance'])) {
            $data['hasActiveInstance'] = (bool) $data['hasActiveInstance'];
        }
        if (\array_key_exists('tracksCompletion', $data) && \is_int($data['tracksCompletion'])) {
            $data['tracksCompletion'] = (bool) $data['tracksCompletion'];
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
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
        }
        if (\array_key_exists('concurrent', $data) && $data['concurrent'] !== null) {
            $object->concurrent = $data['concurrent'];
        }
        elseif (\array_key_exists('concurrent', $data)) {
            $object->concurrent = null;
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
        if (\array_key_exists('createdBy', $data) && $data['createdBy'] !== null) {
            $object->createdBy = $data['createdBy'];
        }
        elseif (\array_key_exists('createdBy', $data)) {
            $object->createdBy = null;
        }
        if (\array_key_exists('crons', $data) && $data['crons'] !== null) {
            $values = [];
            foreach ($data['crons'] as $value) {
                $values[] = $value;
            }
            $object->crons = $values;
        }
        elseif (\array_key_exists('crons', $data)) {
            $object->crons = null;
        }
        if (\array_key_exists('deliveryMaxAttempts', $data) && $data['deliveryMaxAttempts'] !== null) {
            $object->deliveryMaxAttempts = $data['deliveryMaxAttempts'];
        }
        elseif (\array_key_exists('deliveryMaxAttempts', $data)) {
            $object->deliveryMaxAttempts = null;
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
        }
        if (\array_key_exists('hasActiveInstance', $data) && $data['hasActiveInstance'] !== null) {
            $object->hasActiveInstance = $data['hasActiveInstance'];
        }
        elseif (\array_key_exists('hasActiveInstance', $data)) {
            $object->hasActiveInstance = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('lastFiredAt', $data) && $data['lastFiredAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastFiredAt']);
            if (false === $date_1) {
                if (is_string($data['lastFiredAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastFiredAt'])) {
                    try {
                        $date_1 = new \DateTime($data['lastFiredAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastFiredAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastFiredAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastFiredAt = $date_1;
        }
        elseif (\array_key_exists('lastFiredAt', $data)) {
            $object->lastFiredAt = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('payload', $data) && $data['payload'] !== null) {
            $object->payload = $data['payload'];
        }
        elseif (\array_key_exists('payload', $data)) {
            $object->payload = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('targetUrl', $data) && $data['targetUrl'] !== null) {
            $object->targetUrl = $data['targetUrl'];
        }
        elseif (\array_key_exists('targetUrl', $data)) {
            $object->targetUrl = null;
        }
        if (\array_key_exists('timeoutSeconds', $data) && $data['timeoutSeconds'] !== null) {
            $object->timeoutSeconds = $data['timeoutSeconds'];
        }
        elseif (\array_key_exists('timeoutSeconds', $data)) {
            $object->timeoutSeconds = null;
        }
        if (\array_key_exists('timezone', $data) && $data['timezone'] !== null) {
            $object->timezone = $data['timezone'];
        }
        elseif (\array_key_exists('timezone', $data)) {
            $object->timezone = null;
        }
        if (\array_key_exists('tracksCompletion', $data) && $data['tracksCompletion'] !== null) {
            $object->tracksCompletion = $data['tracksCompletion'];
        }
        elseif (\array_key_exists('tracksCompletion', $data)) {
            $object->tracksCompletion = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_2) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_2;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        if (\array_key_exists('updatedBy', $data) && $data['updatedBy'] !== null) {
            $object->updatedBy = $data['updatedBy'];
        }
        elseif (\array_key_exists('updatedBy', $data)) {
            $object->updatedBy = null;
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
        if (array_key_exists('applicationId', get_object_vars($data)) && null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (null !== ($data->concurrent ?? null)) {
            $dataArray['concurrent'] = $data->concurrent;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('createdBy', get_object_vars($data)) && null !== ($data->createdBy ?? null)) {
            $dataArray['createdBy'] = $data->createdBy;
        }
        if (null !== ($data->crons ?? null)) {
            $values = [];
            foreach ($data->crons as $value) {
                $values[] = $value;
            }
            $dataArray['crons'] = $values;
        }
        if (null !== ($data->deliveryMaxAttempts ?? null)) {
            $dataArray['deliveryMaxAttempts'] = $data->deliveryMaxAttempts;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (null !== ($data->hasActiveInstance ?? null)) {
            $dataArray['hasActiveInstance'] = $data->hasActiveInstance;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('lastFiredAt', get_object_vars($data)) && null !== ($data->lastFiredAt ?? null)) {
            $dataArray['lastFiredAt'] = $data->lastFiredAt->format('000000' === $data->lastFiredAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('payload', get_object_vars($data)) && null !== ($data->payload ?? null)) {
            $dataArray['payload'] = $data->payload;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (array_key_exists('targetUrl', get_object_vars($data)) && null !== ($data->targetUrl ?? null)) {
            $dataArray['targetUrl'] = $data->targetUrl;
        }
        if (array_key_exists('timeoutSeconds', get_object_vars($data)) && null !== ($data->timeoutSeconds ?? null)) {
            $dataArray['timeoutSeconds'] = $data->timeoutSeconds;
        }
        if (null !== ($data->timezone ?? null)) {
            $dataArray['timezone'] = $data->timezone;
        }
        if (null !== ($data->tracksCompletion ?? null)) {
            $dataArray['tracksCompletion'] = $data->tracksCompletion;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedBy', get_object_vars($data)) && null !== ($data->updatedBy ?? null)) {
            $dataArray['updatedBy'] = $data->updatedBy;
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ScheduledJobResponse::class => false];
    }
}