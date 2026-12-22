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
class CreateEventRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateEventRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateEventRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateEventRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateEventRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('causationId', $data) && $data['causationId'] !== null) {
            $object->causationId = $data['causationId'];
            unset($data['causationId']);
        }
        elseif (\array_key_exists('causationId', $data)) {
            $object->causationId = null;
            unset($data['causationId']);
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
            unset($data['clientId']);
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
            unset($data['clientId']);
        }
        if (\array_key_exists('contextData', $data) && $data['contextData'] !== null) {
            $values = [];
            foreach ($data['contextData'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\ContextEntryDTO::class, 'json', $context);
            }
            $object->contextData = $values;
            unset($data['contextData']);
        }
        elseif (\array_key_exists('contextData', $data)) {
            $object->contextData = null;
            unset($data['contextData']);
        }
        if (\array_key_exists('correlationId', $data) && $data['correlationId'] !== null) {
            $object->correlationId = $data['correlationId'];
            unset($data['correlationId']);
        }
        elseif (\array_key_exists('correlationId', $data)) {
            $object->correlationId = null;
            unset($data['correlationId']);
        }
        if (\array_key_exists('data', $data) && $data['data'] !== null) {
            $object->data = $data['data'];
            unset($data['data']);
        }
        elseif (\array_key_exists('data', $data)) {
            $object->data = null;
            unset($data['data']);
        }
        if (\array_key_exists('deduplicationId', $data) && $data['deduplicationId'] !== null) {
            $object->deduplicationId = $data['deduplicationId'];
            unset($data['deduplicationId']);
        }
        elseif (\array_key_exists('deduplicationId', $data)) {
            $object->deduplicationId = null;
            unset($data['deduplicationId']);
        }
        if (\array_key_exists('eventType', $data) && $data['eventType'] !== null) {
            $object->eventType = $data['eventType'];
            unset($data['eventType']);
        }
        elseif (\array_key_exists('eventType', $data)) {
            $object->eventType = null;
            unset($data['eventType']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('messageGroup', $data) && $data['messageGroup'] !== null) {
            $object->messageGroup = $data['messageGroup'];
            unset($data['messageGroup']);
        }
        elseif (\array_key_exists('messageGroup', $data)) {
            $object->messageGroup = null;
            unset($data['messageGroup']);
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
            unset($data['source']);
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
            unset($data['source']);
        }
        if (\array_key_exists('subject', $data) && $data['subject'] !== null) {
            $object->subject = $data['subject'];
            unset($data['subject']);
        }
        elseif (\array_key_exists('subject', $data)) {
            $object->subject = null;
            unset($data['subject']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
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
        if (null !== ($data->data ?? null)) {
            $dataArray['data'] = $data->data;
        }
        if (array_key_exists('deduplicationId', get_object_vars($data)) && null !== ($data->deduplicationId ?? null)) {
            $dataArray['deduplicationId'] = $data->deduplicationId;
        }
        if (null !== ($data->eventType ?? null)) {
            $dataArray['eventType'] = $data->eventType;
        }
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('messageGroup', get_object_vars($data)) && null !== ($data->messageGroup ?? null)) {
            $dataArray['messageGroup'] = $data->messageGroup;
        }
        if (array_key_exists('source', get_object_vars($data)) && null !== ($data->source ?? null)) {
            $dataArray['source'] = $data->source;
        }
        if (array_key_exists('subject', get_object_vars($data)) && null !== ($data->subject ?? null)) {
            $dataArray['subject'] = $data->subject;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CreateEventRequest::class => false];
    }
}