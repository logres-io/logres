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
class ScheduledJobInstanceResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ScheduledJobInstanceResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ScheduledJobInstanceResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ScheduledJobInstanceResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ScheduledJobInstanceResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('completedAt', $data) && $data['completedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['completedAt']);
            if (false === $date) {
                if (is_string($data['completedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['completedAt'])) {
                    try {
                        $date = new \DateTime($data['completedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['completedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['completedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->completedAt = $date;
        }
        elseif (\array_key_exists('completedAt', $data)) {
            $object->completedAt = null;
        }
        if (\array_key_exists('completionResult', $data) && $data['completionResult'] !== null) {
            $object->completionResult = $data['completionResult'];
        }
        elseif (\array_key_exists('completionResult', $data)) {
            $object->completionResult = null;
        }
        if (\array_key_exists('completionStatus', $data) && $data['completionStatus'] !== null) {
            $object->completionStatus = $data['completionStatus'];
        }
        elseif (\array_key_exists('completionStatus', $data)) {
            $object->completionStatus = null;
        }
        if (\array_key_exists('correlationId', $data) && $data['correlationId'] !== null) {
            $object->correlationId = $data['correlationId'];
        }
        elseif (\array_key_exists('correlationId', $data)) {
            $object->correlationId = null;
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date_1) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_1 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_1;
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
        }
        if (\array_key_exists('deliveredAt', $data) && $data['deliveredAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['deliveredAt']);
            if (false === $date_2) {
                if (is_string($data['deliveredAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['deliveredAt'])) {
                    try {
                        $date_2 = new \DateTime($data['deliveredAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['deliveredAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['deliveredAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->deliveredAt = $date_2;
        }
        elseif (\array_key_exists('deliveredAt', $data)) {
            $object->deliveredAt = null;
        }
        if (\array_key_exists('deliveryAttempts', $data) && $data['deliveryAttempts'] !== null) {
            $object->deliveryAttempts = $data['deliveryAttempts'];
        }
        elseif (\array_key_exists('deliveryAttempts', $data)) {
            $object->deliveryAttempts = null;
        }
        if (\array_key_exists('deliveryError', $data) && $data['deliveryError'] !== null) {
            $object->deliveryError = $data['deliveryError'];
        }
        elseif (\array_key_exists('deliveryError', $data)) {
            $object->deliveryError = null;
        }
        if (\array_key_exists('firedAt', $data) && $data['firedAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['firedAt']);
            if (false === $date_3) {
                if (is_string($data['firedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['firedAt'])) {
                    try {
                        $date_3 = new \DateTime($data['firedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['firedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['firedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->firedAt = $date_3;
        }
        elseif (\array_key_exists('firedAt', $data)) {
            $object->firedAt = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('jobCode', $data) && $data['jobCode'] !== null) {
            $object->jobCode = $data['jobCode'];
        }
        elseif (\array_key_exists('jobCode', $data)) {
            $object->jobCode = null;
        }
        if (\array_key_exists('scheduledFor', $data) && $data['scheduledFor'] !== null) {
            $date_4 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['scheduledFor']);
            if (false === $date_4) {
                if (is_string($data['scheduledFor']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['scheduledFor'])) {
                    try {
                        $date_4 = new \DateTime($data['scheduledFor']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['scheduledFor'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['scheduledFor'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->scheduledFor = $date_4;
        }
        elseif (\array_key_exists('scheduledFor', $data)) {
            $object->scheduledFor = null;
        }
        if (\array_key_exists('scheduledJobId', $data) && $data['scheduledJobId'] !== null) {
            $object->scheduledJobId = $data['scheduledJobId'];
        }
        elseif (\array_key_exists('scheduledJobId', $data)) {
            $object->scheduledJobId = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('triggerKind', $data) && $data['triggerKind'] !== null) {
            $object->triggerKind = $data['triggerKind'];
        }
        elseif (\array_key_exists('triggerKind', $data)) {
            $object->triggerKind = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('completedAt', get_object_vars($data)) && null !== ($data->completedAt ?? null)) {
            $dataArray['completedAt'] = $data->completedAt->format('000000' === $data->completedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('completionResult', get_object_vars($data)) && null !== ($data->completionResult ?? null)) {
            $dataArray['completionResult'] = $data->completionResult;
        }
        if (array_key_exists('completionStatus', get_object_vars($data)) && null !== ($data->completionStatus ?? null)) {
            $dataArray['completionStatus'] = $data->completionStatus;
        }
        if (array_key_exists('correlationId', get_object_vars($data)) && null !== ($data->correlationId ?? null)) {
            $dataArray['correlationId'] = $data->correlationId;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('deliveredAt', get_object_vars($data)) && null !== ($data->deliveredAt ?? null)) {
            $dataArray['deliveredAt'] = $data->deliveredAt->format('000000' === $data->deliveredAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->deliveryAttempts ?? null)) {
            $dataArray['deliveryAttempts'] = $data->deliveryAttempts;
        }
        if (array_key_exists('deliveryError', get_object_vars($data)) && null !== ($data->deliveryError ?? null)) {
            $dataArray['deliveryError'] = $data->deliveryError;
        }
        if (null !== ($data->firedAt ?? null)) {
            $dataArray['firedAt'] = $data->firedAt->format('000000' === $data->firedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->jobCode ?? null)) {
            $dataArray['jobCode'] = $data->jobCode;
        }
        if (array_key_exists('scheduledFor', get_object_vars($data)) && null !== ($data->scheduledFor ?? null)) {
            $dataArray['scheduledFor'] = $data->scheduledFor->format('000000' === $data->scheduledFor->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->scheduledJobId ?? null)) {
            $dataArray['scheduledJobId'] = $data->scheduledJobId;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (null !== ($data->triggerKind ?? null)) {
            $dataArray['triggerKind'] = $data->triggerKind;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ScheduledJobInstanceResponse::class => false];
    }
}