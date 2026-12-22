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
class EventResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\EventResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\EventResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\EventResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\EventResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('dataUnavailable', $data) && \is_int($data['dataUnavailable'])) {
            $data['dataUnavailable'] = (bool) $data['dataUnavailable'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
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
        if (\array_key_exists('causationId', $data) && $data['causationId'] !== null) {
            $object->causationId = $data['causationId'];
        }
        elseif (\array_key_exists('causationId', $data)) {
            $object->causationId = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('contextData', $data) && $data['contextData'] !== null) {
            $values = [];
            foreach ($data['contextData'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\ContextEntryDTO::class, 'json', $context);
            }
            $object->contextData = $values;
        }
        elseif (\array_key_exists('contextData', $data)) {
            $object->contextData = null;
        }
        if (\array_key_exists('correlationId', $data) && $data['correlationId'] !== null) {
            $object->correlationId = $data['correlationId'];
        }
        elseif (\array_key_exists('correlationId', $data)) {
            $object->correlationId = null;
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
        if (\array_key_exists('data', $data) && $data['data'] !== null) {
            $object->data = $data['data'];
        }
        elseif (\array_key_exists('data', $data)) {
            $object->data = null;
        }
        if (\array_key_exists('dataSize', $data) && $data['dataSize'] !== null) {
            $object->dataSize = $data['dataSize'];
        }
        elseif (\array_key_exists('dataSize', $data)) {
            $object->dataSize = null;
        }
        if (\array_key_exists('dataUnavailable', $data) && $data['dataUnavailable'] !== null) {
            $object->dataUnavailable = $data['dataUnavailable'];
        }
        elseif (\array_key_exists('dataUnavailable', $data)) {
            $object->dataUnavailable = null;
        }
        if (\array_key_exists('deduplicationId', $data) && $data['deduplicationId'] !== null) {
            $object->deduplicationId = $data['deduplicationId'];
        }
        elseif (\array_key_exists('deduplicationId', $data)) {
            $object->deduplicationId = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('messageGroup', $data) && $data['messageGroup'] !== null) {
            $object->messageGroup = $data['messageGroup'];
        }
        elseif (\array_key_exists('messageGroup', $data)) {
            $object->messageGroup = null;
        }
        if (\array_key_exists('projectedAt', $data) && $data['projectedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['projectedAt']);
            if (false === $date_1) {
                if (is_string($data['projectedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['projectedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['projectedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['projectedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['projectedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->projectedAt = $date_1;
        }
        elseif (\array_key_exists('projectedAt', $data)) {
            $object->projectedAt = null;
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
        }
        if (\array_key_exists('specVersion', $data) && $data['specVersion'] !== null) {
            $object->specVersion = $data['specVersion'];
        }
        elseif (\array_key_exists('specVersion', $data)) {
            $object->specVersion = null;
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
        if (\array_key_exists('time', $data) && $data['time'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['time']);
            if (false === $date_2) {
                if (is_string($data['time']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['time'])) {
                    try {
                        $date_2 = new \DateTime($data['time']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['time'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['time'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->time = $date_2;
        }
        elseif (\array_key_exists('time', $data)) {
            $object->time = null;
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
        if (array_key_exists('aggregate', get_object_vars($data)) && null !== ($data->aggregate ?? null)) {
            $dataArray['aggregate'] = $data->aggregate;
        }
        if (array_key_exists('application', get_object_vars($data)) && null !== ($data->application ?? null)) {
            $dataArray['application'] = $data->application;
        }
        if (array_key_exists('causationId', get_object_vars($data)) && null !== ($data->causationId ?? null)) {
            $dataArray['causationId'] = $data->causationId;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('contextData', get_object_vars($data)) && null !== ($data->contextData ?? null)) {
            $values = [];
            foreach ($data->contextData as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['contextData'] = $values;
        }
        if (array_key_exists('correlationId', get_object_vars($data)) && null !== ($data->correlationId ?? null)) {
            $dataArray['correlationId'] = $data->correlationId;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('data', get_object_vars($data)) && null !== ($data->data ?? null)) {
            $dataArray['data'] = $data->data;
        }
        if (array_key_exists('dataSize', get_object_vars($data)) && null !== ($data->dataSize ?? null)) {
            $dataArray['dataSize'] = $data->dataSize;
        }
        if (array_key_exists('dataUnavailable', get_object_vars($data)) && null !== ($data->dataUnavailable ?? null)) {
            $dataArray['dataUnavailable'] = $data->dataUnavailable;
        }
        if (null !== ($data->deduplicationId ?? null)) {
            $dataArray['deduplicationId'] = $data->deduplicationId;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('messageGroup', get_object_vars($data)) && null !== ($data->messageGroup ?? null)) {
            $dataArray['messageGroup'] = $data->messageGroup;
        }
        if (array_key_exists('projectedAt', get_object_vars($data)) && null !== ($data->projectedAt ?? null)) {
            $dataArray['projectedAt'] = $data->projectedAt->format('000000' === $data->projectedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->source ?? null)) {
            $dataArray['source'] = $data->source;
        }
        if (null !== ($data->specVersion ?? null)) {
            $dataArray['specVersion'] = $data->specVersion;
        }
        if (array_key_exists('subdomain', get_object_vars($data)) && null !== ($data->subdomain ?? null)) {
            $dataArray['subdomain'] = $data->subdomain;
        }
        if (null !== ($data->subject ?? null)) {
            $dataArray['subject'] = $data->subject;
        }
        if (null !== ($data->time ?? null)) {
            $dataArray['time'] = $data->time->format('000000' === $data->time->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\EventResponse::class => false];
    }
}