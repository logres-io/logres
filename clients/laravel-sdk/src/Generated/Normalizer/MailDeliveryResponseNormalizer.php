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
class MailDeliveryResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\MailDeliveryResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\MailDeliveryResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\MailDeliveryResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\MailDeliveryResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('attempts', $data) && $data['attempts'] !== null) {
            $object->attempts = $data['attempts'];
        }
        elseif (\array_key_exists('attempts', $data)) {
            $object->attempts = null;
        }
        if (\array_key_exists('bouncedAt', $data) && $data['bouncedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['bouncedAt']);
            if (false === $date) {
                if (is_string($data['bouncedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['bouncedAt'])) {
                    try {
                        $date = new \DateTime($data['bouncedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['bouncedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['bouncedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->bouncedAt = $date;
        }
        elseif (\array_key_exists('bouncedAt', $data)) {
            $object->bouncedAt = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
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
        if (\array_key_exists('droppedAt', $data) && $data['droppedAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['droppedAt']);
            if (false === $date_3) {
                if (is_string($data['droppedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['droppedAt'])) {
                    try {
                        $date_3 = new \DateTime($data['droppedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['droppedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['droppedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->droppedAt = $date_3;
        }
        elseif (\array_key_exists('droppedAt', $data)) {
            $object->droppedAt = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('lastError', $data) && $data['lastError'] !== null) {
            $object->lastError = $data['lastError'];
        }
        elseif (\array_key_exists('lastError', $data)) {
            $object->lastError = null;
        }
        if (\array_key_exists('messageId', $data) && $data['messageId'] !== null) {
            $object->messageId = $data['messageId'];
        }
        elseif (\array_key_exists('messageId', $data)) {
            $object->messageId = null;
        }
        if (\array_key_exists('provider', $data) && $data['provider'] !== null) {
            $object->provider = $data['provider'];
        }
        elseif (\array_key_exists('provider', $data)) {
            $object->provider = null;
        }
        if (\array_key_exists('reason', $data) && $data['reason'] !== null) {
            $object->reason = $data['reason'];
        }
        elseif (\array_key_exists('reason', $data)) {
            $object->reason = null;
        }
        if (\array_key_exists('recipient', $data) && $data['recipient'] !== null) {
            $object->recipient = $data['recipient'];
        }
        elseif (\array_key_exists('recipient', $data)) {
            $object->recipient = null;
        }
        if (\array_key_exists('reference', $data) && $data['reference'] !== null) {
            $object->reference = $data['reference'];
        }
        elseif (\array_key_exists('reference', $data)) {
            $object->reference = null;
        }
        if (\array_key_exists('role', $data) && $data['role'] !== null) {
            $object->role = $data['role'];
        }
        elseif (\array_key_exists('role', $data)) {
            $object->role = null;
        }
        if (\array_key_exists('sentAt', $data) && $data['sentAt'] !== null) {
            $date_4 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['sentAt']);
            if (false === $date_4) {
                if (is_string($data['sentAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['sentAt'])) {
                    try {
                        $date_4 = new \DateTime($data['sentAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['sentAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['sentAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->sentAt = $date_4;
        }
        elseif (\array_key_exists('sentAt', $data)) {
            $object->sentAt = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('subject', $data) && $data['subject'] !== null) {
            $object->subject = $data['subject'];
        }
        elseif (\array_key_exists('subject', $data)) {
            $object->subject = null;
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $object->type = $data['type'];
        }
        elseif (\array_key_exists('type', $data)) {
            $object->type = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->attempts ?? null)) {
            $dataArray['attempts'] = $data->attempts;
        }
        if (array_key_exists('bouncedAt', get_object_vars($data)) && null !== ($data->bouncedAt ?? null)) {
            $dataArray['bouncedAt'] = $data->bouncedAt->format('000000' === $data->bouncedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('deliveredAt', get_object_vars($data)) && null !== ($data->deliveredAt ?? null)) {
            $dataArray['deliveredAt'] = $data->deliveredAt->format('000000' === $data->deliveredAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('droppedAt', get_object_vars($data)) && null !== ($data->droppedAt ?? null)) {
            $dataArray['droppedAt'] = $data->droppedAt->format('000000' === $data->droppedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('lastError', get_object_vars($data)) && null !== ($data->lastError ?? null)) {
            $dataArray['lastError'] = $data->lastError;
        }
        if (null !== ($data->messageId ?? null)) {
            $dataArray['messageId'] = $data->messageId;
        }
        if (array_key_exists('provider', get_object_vars($data)) && null !== ($data->provider ?? null)) {
            $dataArray['provider'] = $data->provider;
        }
        if (array_key_exists('reason', get_object_vars($data)) && null !== ($data->reason ?? null)) {
            $dataArray['reason'] = $data->reason;
        }
        if (null !== ($data->recipient ?? null)) {
            $dataArray['recipient'] = $data->recipient;
        }
        if (array_key_exists('reference', get_object_vars($data)) && null !== ($data->reference ?? null)) {
            $dataArray['reference'] = $data->reference;
        }
        if (null !== ($data->role ?? null)) {
            $dataArray['role'] = $data->role;
        }
        if (array_key_exists('sentAt', get_object_vars($data)) && null !== ($data->sentAt ?? null)) {
            $dataArray['sentAt'] = $data->sentAt->format('000000' === $data->sentAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (null !== ($data->subject ?? null)) {
            $dataArray['subject'] = $data->subject;
        }
        if (null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\MailDeliveryResponse::class => false];
    }
}