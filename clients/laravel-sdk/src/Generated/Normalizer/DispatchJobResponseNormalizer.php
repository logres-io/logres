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
class DispatchJobResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\DispatchJobResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\DispatchJobResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\DispatchJobResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\DispatchJobResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('dataOnly', $data) && \is_int($data['dataOnly'])) {
            $data['dataOnly'] = (bool) $data['dataOnly'];
        }
        if (\array_key_exists('payloadUnavailable', $data) && \is_int($data['payloadUnavailable'])) {
            $data['payloadUnavailable'] = (bool) $data['payloadUnavailable'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('attemptCount', $data) && $data['attemptCount'] !== null) {
            $object->attemptCount = $data['attemptCount'];
        }
        elseif (\array_key_exists('attemptCount', $data)) {
            $object->attemptCount = null;
        }
        if (\array_key_exists('attempts', $data) && $data['attempts'] !== null) {
            $values = [];
            foreach ($data['attempts'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\AttemptDTO::class, 'json', $context);
            }
            $object->attempts = $values;
        }
        elseif (\array_key_exists('attempts', $data)) {
            $object->attempts = null;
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
        if (\array_key_exists('dataOnly', $data) && $data['dataOnly'] !== null) {
            $object->dataOnly = $data['dataOnly'];
        }
        elseif (\array_key_exists('dataOnly', $data)) {
            $object->dataOnly = null;
        }
        if (\array_key_exists('descriptor', $data) && $data['descriptor'] !== null) {
            $object->descriptor = $data['descriptor'];
        }
        elseif (\array_key_exists('descriptor', $data)) {
            $object->descriptor = null;
        }
        if (\array_key_exists('dispatchPoolId', $data) && $data['dispatchPoolId'] !== null) {
            $object->dispatchPoolId = $data['dispatchPoolId'];
        }
        elseif (\array_key_exists('dispatchPoolId', $data)) {
            $object->dispatchPoolId = null;
        }
        if (\array_key_exists('durationMillis', $data) && $data['durationMillis'] !== null) {
            $object->durationMillis = $data['durationMillis'];
        }
        elseif (\array_key_exists('durationMillis', $data)) {
            $object->durationMillis = null;
        }
        if (\array_key_exists('eventId', $data) && $data['eventId'] !== null) {
            $object->eventId = $data['eventId'];
        }
        elseif (\array_key_exists('eventId', $data)) {
            $object->eventId = null;
        }
        if (\array_key_exists('expiresAt', $data) && $data['expiresAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['expiresAt']);
            if (false === $date_2) {
                if (is_string($data['expiresAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['expiresAt'])) {
                    try {
                        $date_2 = new \DateTime($data['expiresAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['expiresAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['expiresAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->expiresAt = $date_2;
        }
        elseif (\array_key_exists('expiresAt', $data)) {
            $object->expiresAt = null;
        }
        if (\array_key_exists('externalId', $data) && $data['externalId'] !== null) {
            $object->externalId = $data['externalId'];
        }
        elseif (\array_key_exists('externalId', $data)) {
            $object->externalId = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('idempotencyKey', $data) && $data['idempotencyKey'] !== null) {
            $object->idempotencyKey = $data['idempotencyKey'];
        }
        elseif (\array_key_exists('idempotencyKey', $data)) {
            $object->idempotencyKey = null;
        }
        if (\array_key_exists('kind', $data) && $data['kind'] !== null) {
            $object->kind = $data['kind'];
        }
        elseif (\array_key_exists('kind', $data)) {
            $object->kind = null;
        }
        if (\array_key_exists('lastAttemptAt', $data) && $data['lastAttemptAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastAttemptAt']);
            if (false === $date_3) {
                if (is_string($data['lastAttemptAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastAttemptAt'])) {
                    try {
                        $date_3 = new \DateTime($data['lastAttemptAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastAttemptAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastAttemptAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastAttemptAt = $date_3;
        }
        elseif (\array_key_exists('lastAttemptAt', $data)) {
            $object->lastAttemptAt = null;
        }
        if (\array_key_exists('lastError', $data) && $data['lastError'] !== null) {
            $object->lastError = $data['lastError'];
        }
        elseif (\array_key_exists('lastError', $data)) {
            $object->lastError = null;
        }
        if (\array_key_exists('maxRetries', $data) && $data['maxRetries'] !== null) {
            $object->maxRetries = $data['maxRetries'];
        }
        elseif (\array_key_exists('maxRetries', $data)) {
            $object->maxRetries = null;
        }
        if (\array_key_exists('messageGroup', $data) && $data['messageGroup'] !== null) {
            $object->messageGroup = $data['messageGroup'];
        }
        elseif (\array_key_exists('messageGroup', $data)) {
            $object->messageGroup = null;
        }
        if (\array_key_exists('metadata', $data) && $data['metadata'] !== null) {
            $values_1 = [];
            foreach ($data['metadata'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\MetadataDTO::class, 'json', $context);
            }
            $object->metadata = $values_1;
        }
        elseif (\array_key_exists('metadata', $data)) {
            $object->metadata = null;
        }
        if (\array_key_exists('mode', $data) && $data['mode'] !== null) {
            $object->mode = $data['mode'];
        }
        elseif (\array_key_exists('mode', $data)) {
            $object->mode = null;
        }
        if (\array_key_exists('payload', $data) && $data['payload'] !== null) {
            $object->payload = $data['payload'];
        }
        elseif (\array_key_exists('payload', $data)) {
            $object->payload = null;
        }
        if (\array_key_exists('payloadContentType', $data) && $data['payloadContentType'] !== null) {
            $object->payloadContentType = $data['payloadContentType'];
        }
        elseif (\array_key_exists('payloadContentType', $data)) {
            $object->payloadContentType = null;
        }
        if (\array_key_exists('payloadUnavailable', $data) && $data['payloadUnavailable'] !== null) {
            $object->payloadUnavailable = $data['payloadUnavailable'];
        }
        elseif (\array_key_exists('payloadUnavailable', $data)) {
            $object->payloadUnavailable = null;
        }
        if (\array_key_exists('protocol', $data) && $data['protocol'] !== null) {
            $object->protocol = $data['protocol'];
        }
        elseif (\array_key_exists('protocol', $data)) {
            $object->protocol = null;
        }
        if (\array_key_exists('retryStrategy', $data) && $data['retryStrategy'] !== null) {
            $object->retryStrategy = $data['retryStrategy'];
        }
        elseif (\array_key_exists('retryStrategy', $data)) {
            $object->retryStrategy = null;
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
        if (\array_key_exists('schemaId', $data) && $data['schemaId'] !== null) {
            $object->schemaId = $data['schemaId'];
        }
        elseif (\array_key_exists('schemaId', $data)) {
            $object->schemaId = null;
        }
        if (\array_key_exists('sequence', $data) && $data['sequence'] !== null) {
            $object->sequence = $data['sequence'];
        }
        elseif (\array_key_exists('sequence', $data)) {
            $object->sequence = null;
        }
        if (\array_key_exists('serviceAccountId', $data) && $data['serviceAccountId'] !== null) {
            $object->serviceAccountId = $data['serviceAccountId'];
        }
        elseif (\array_key_exists('serviceAccountId', $data)) {
            $object->serviceAccountId = null;
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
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
        if (\array_key_exists('subscriptionId', $data) && $data['subscriptionId'] !== null) {
            $object->subscriptionId = $data['subscriptionId'];
        }
        elseif (\array_key_exists('subscriptionId', $data)) {
            $object->subscriptionId = null;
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
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_5 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_5) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_5 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_5;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->attemptCount ?? null)) {
            $dataArray['attemptCount'] = $data->attemptCount;
        }
        if (array_key_exists('attempts', get_object_vars($data)) && null !== ($data->attempts ?? null)) {
            $values = [];
            foreach ($data->attempts as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['attempts'] = $values;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('completedAt', get_object_vars($data)) && null !== ($data->completedAt ?? null)) {
            $dataArray['completedAt'] = $data->completedAt->format('000000' === $data->completedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('correlationId', get_object_vars($data)) && null !== ($data->correlationId ?? null)) {
            $dataArray['correlationId'] = $data->correlationId;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->dataOnly ?? null)) {
            $dataArray['dataOnly'] = $data->dataOnly;
        }
        if (array_key_exists('descriptor', get_object_vars($data)) && null !== ($data->descriptor ?? null)) {
            $dataArray['descriptor'] = $data->descriptor;
        }
        if (array_key_exists('dispatchPoolId', get_object_vars($data)) && null !== ($data->dispatchPoolId ?? null)) {
            $dataArray['dispatchPoolId'] = $data->dispatchPoolId;
        }
        if (array_key_exists('durationMillis', get_object_vars($data)) && null !== ($data->durationMillis ?? null)) {
            $dataArray['durationMillis'] = $data->durationMillis;
        }
        if (array_key_exists('eventId', get_object_vars($data)) && null !== ($data->eventId ?? null)) {
            $dataArray['eventId'] = $data->eventId;
        }
        if (array_key_exists('expiresAt', get_object_vars($data)) && null !== ($data->expiresAt ?? null)) {
            $dataArray['expiresAt'] = $data->expiresAt->format('000000' === $data->expiresAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('externalId', get_object_vars($data)) && null !== ($data->externalId ?? null)) {
            $dataArray['externalId'] = $data->externalId;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('idempotencyKey', get_object_vars($data)) && null !== ($data->idempotencyKey ?? null)) {
            $dataArray['idempotencyKey'] = $data->idempotencyKey;
        }
        if (null !== ($data->kind ?? null)) {
            $dataArray['kind'] = $data->kind;
        }
        if (array_key_exists('lastAttemptAt', get_object_vars($data)) && null !== ($data->lastAttemptAt ?? null)) {
            $dataArray['lastAttemptAt'] = $data->lastAttemptAt->format('000000' === $data->lastAttemptAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('lastError', get_object_vars($data)) && null !== ($data->lastError ?? null)) {
            $dataArray['lastError'] = $data->lastError;
        }
        if (null !== ($data->maxRetries ?? null)) {
            $dataArray['maxRetries'] = $data->maxRetries;
        }
        if (array_key_exists('messageGroup', get_object_vars($data)) && null !== ($data->messageGroup ?? null)) {
            $dataArray['messageGroup'] = $data->messageGroup;
        }
        if (array_key_exists('metadata', get_object_vars($data)) && null !== ($data->metadata ?? null)) {
            $values_1 = [];
            foreach ($data->metadata as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['metadata'] = $values_1;
        }
        if (null !== ($data->mode ?? null)) {
            $dataArray['mode'] = $data->mode;
        }
        if (array_key_exists('payload', get_object_vars($data)) && null !== ($data->payload ?? null)) {
            $dataArray['payload'] = $data->payload;
        }
        if (null !== ($data->payloadContentType ?? null)) {
            $dataArray['payloadContentType'] = $data->payloadContentType;
        }
        if (array_key_exists('payloadUnavailable', get_object_vars($data)) && null !== ($data->payloadUnavailable ?? null)) {
            $dataArray['payloadUnavailable'] = $data->payloadUnavailable;
        }
        if (null !== ($data->protocol ?? null)) {
            $dataArray['protocol'] = $data->protocol;
        }
        if (null !== ($data->retryStrategy ?? null)) {
            $dataArray['retryStrategy'] = $data->retryStrategy;
        }
        if (array_key_exists('scheduledFor', get_object_vars($data)) && null !== ($data->scheduledFor ?? null)) {
            $dataArray['scheduledFor'] = $data->scheduledFor->format('000000' === $data->scheduledFor->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('schemaId', get_object_vars($data)) && null !== ($data->schemaId ?? null)) {
            $dataArray['schemaId'] = $data->schemaId;
        }
        if (null !== ($data->sequence ?? null)) {
            $dataArray['sequence'] = $data->sequence;
        }
        if (array_key_exists('serviceAccountId', get_object_vars($data)) && null !== ($data->serviceAccountId ?? null)) {
            $dataArray['serviceAccountId'] = $data->serviceAccountId;
        }
        if (array_key_exists('source', get_object_vars($data)) && null !== ($data->source ?? null)) {
            $dataArray['source'] = $data->source;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (array_key_exists('subject', get_object_vars($data)) && null !== ($data->subject ?? null)) {
            $dataArray['subject'] = $data->subject;
        }
        if (array_key_exists('subscriptionId', get_object_vars($data)) && null !== ($data->subscriptionId ?? null)) {
            $dataArray['subscriptionId'] = $data->subscriptionId;
        }
        if (null !== ($data->targetUrl ?? null)) {
            $dataArray['targetUrl'] = $data->targetUrl;
        }
        if (null !== ($data->timeoutSeconds ?? null)) {
            $dataArray['timeoutSeconds'] = $data->timeoutSeconds;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\DispatchJobResponse::class => false];
    }
}