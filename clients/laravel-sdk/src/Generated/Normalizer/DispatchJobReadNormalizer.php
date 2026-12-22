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
class DispatchJobReadNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\DispatchJobRead::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\DispatchJobRead::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\DispatchJobRead();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\DispatchJobRead::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('aggregate', $data) && $data['aggregate'] !== null) {
            $object->aggregate = $data['aggregate'];
        }
        elseif (\array_key_exists('aggregate', $data)) {
            $object->aggregate = null;
        }
        if (\array_key_exists('application', $data) && $data['application'] !== null) {
            $object->application = $data['application'];
        }
        elseif (\array_key_exists('application', $data)) {
            $object->application = null;
        }
        if (\array_key_exists('attemptCount', $data) && $data['attemptCount'] !== null) {
            $object->attemptCount = $data['attemptCount'];
        }
        elseif (\array_key_exists('attemptCount', $data)) {
            $object->attemptCount = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('clientIdentifier', $data) && $data['clientIdentifier'] !== null) {
            $object->clientIdentifier = $data['clientIdentifier'];
        }
        elseif (\array_key_exists('clientIdentifier', $data)) {
            $object->clientIdentifier = null;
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
        if (\array_key_exists('descriptor', $data) && $data['descriptor'] !== null) {
            $object->descriptor = $data['descriptor'];
        }
        elseif (\array_key_exists('descriptor', $data)) {
            $object->descriptor = null;
        }
        if (\array_key_exists('dispatchMode', $data) && $data['dispatchMode'] !== null) {
            $object->dispatchMode = $data['dispatchMode'];
        }
        elseif (\array_key_exists('dispatchMode', $data)) {
            $object->dispatchMode = null;
        }
        if (\array_key_exists('eventId', $data) && $data['eventId'] !== null) {
            $object->eventId = $data['eventId'];
        }
        elseif (\array_key_exists('eventId', $data)) {
            $object->eventId = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('kind', $data) && $data['kind'] !== null) {
            $object->kind = $data['kind'];
        }
        elseif (\array_key_exists('kind', $data)) {
            $object->kind = null;
        }
        if (\array_key_exists('lastAttemptAt', $data) && $data['lastAttemptAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastAttemptAt']);
            if (false === $date_2) {
                if (is_string($data['lastAttemptAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastAttemptAt'])) {
                    try {
                        $date_2 = new \DateTime($data['lastAttemptAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastAttemptAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastAttemptAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastAttemptAt = $date_2;
        }
        elseif (\array_key_exists('lastAttemptAt', $data)) {
            $object->lastAttemptAt = null;
        }
        if (\array_key_exists('messageGroup', $data) && $data['messageGroup'] !== null) {
            $object->messageGroup = $data['messageGroup'];
        }
        elseif (\array_key_exists('messageGroup', $data)) {
            $object->messageGroup = null;
        }
        if (\array_key_exists('metadata', $data) && $data['metadata'] !== null) {
            $values = [];
            foreach ($data['metadata'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\MetadataDTO::class, 'json', $context);
            }
            $object->metadata = $values;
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
        if (\array_key_exists('priority', $data) && $data['priority'] !== null) {
            $object->priority = $data['priority'];
        }
        elseif (\array_key_exists('priority', $data)) {
            $object->priority = null;
        }
        if (\array_key_exists('scheduledFor', $data) && $data['scheduledFor'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['scheduledFor']);
            if (false === $date_3) {
                if (is_string($data['scheduledFor']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['scheduledFor'])) {
                    try {
                        $date_3 = new \DateTime($data['scheduledFor']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['scheduledFor'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['scheduledFor'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->scheduledFor = $date_3;
        }
        elseif (\array_key_exists('scheduledFor', $data)) {
            $object->scheduledFor = null;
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
        if (\array_key_exists('subdomain', $data) && $data['subdomain'] !== null) {
            $object->subdomain = $data['subdomain'];
        }
        elseif (\array_key_exists('subdomain', $data)) {
            $object->subdomain = null;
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
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_4 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_4) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_4 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_4;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('aggregate', get_object_vars($data)) && null !== ($data->aggregate ?? null)) {
            $dataArray['aggregate'] = $data->aggregate;
        }
        if (array_key_exists('application', get_object_vars($data)) && null !== ($data->application ?? null)) {
            $dataArray['application'] = $data->application;
        }
        if (null !== ($data->attemptCount ?? null)) {
            $dataArray['attemptCount'] = $data->attemptCount;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('clientIdentifier', get_object_vars($data)) && null !== ($data->clientIdentifier ?? null)) {
            $dataArray['clientIdentifier'] = $data->clientIdentifier;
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
        if (array_key_exists('descriptor', get_object_vars($data)) && null !== ($data->descriptor ?? null)) {
            $dataArray['descriptor'] = $data->descriptor;
        }
        if (array_key_exists('dispatchMode', get_object_vars($data)) && null !== ($data->dispatchMode ?? null)) {
            $dataArray['dispatchMode'] = $data->dispatchMode;
        }
        if (array_key_exists('eventId', get_object_vars($data)) && null !== ($data->eventId ?? null)) {
            $dataArray['eventId'] = $data->eventId;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->kind ?? null)) {
            $dataArray['kind'] = $data->kind;
        }
        if (array_key_exists('lastAttemptAt', get_object_vars($data)) && null !== ($data->lastAttemptAt ?? null)) {
            $dataArray['lastAttemptAt'] = $data->lastAttemptAt->format('000000' === $data->lastAttemptAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('messageGroup', get_object_vars($data)) && null !== ($data->messageGroup ?? null)) {
            $dataArray['messageGroup'] = $data->messageGroup;
        }
        if (array_key_exists('metadata', get_object_vars($data)) && null !== ($data->metadata ?? null)) {
            $values = [];
            foreach ($data->metadata as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['metadata'] = $values;
        }
        if (null !== ($data->mode ?? null)) {
            $dataArray['mode'] = $data->mode;
        }
        if (array_key_exists('priority', get_object_vars($data)) && null !== ($data->priority ?? null)) {
            $dataArray['priority'] = $data->priority;
        }
        if (array_key_exists('scheduledFor', get_object_vars($data)) && null !== ($data->scheduledFor ?? null)) {
            $dataArray['scheduledFor'] = $data->scheduledFor->format('000000' === $data->scheduledFor->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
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
        if (array_key_exists('subdomain', get_object_vars($data)) && null !== ($data->subdomain ?? null)) {
            $dataArray['subdomain'] = $data->subdomain;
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
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\DispatchJobRead::class => false];
    }
}