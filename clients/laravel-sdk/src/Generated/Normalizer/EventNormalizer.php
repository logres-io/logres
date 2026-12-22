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
class EventNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\Event::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\Event::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\Event();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\Event::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('causationId', $data) && $data['causationId'] !== null) {
            $object->causationId = $data['causationId'];
        }
        elseif (\array_key_exists('causationId', $data)) {
            $object->causationId = null;
        }
        if (\array_key_exists('contentType', $data) && $data['contentType'] !== null) {
            $object->contentType = $data['contentType'];
        }
        elseif (\array_key_exists('contentType', $data)) {
            $object->contentType = null;
        }
        if (\array_key_exists('correlationId', $data) && $data['correlationId'] !== null) {
            $object->correlationId = $data['correlationId'];
        }
        elseif (\array_key_exists('correlationId', $data)) {
            $object->correlationId = null;
        }
        if (\array_key_exists('dedupId', $data) && $data['dedupId'] !== null) {
            $object->dedupId = $data['dedupId'];
        }
        elseif (\array_key_exists('dedupId', $data)) {
            $object->dedupId = null;
        }
        if (\array_key_exists('messageGroup', $data) && $data['messageGroup'] !== null) {
            $object->messageGroup = $data['messageGroup'];
        }
        elseif (\array_key_exists('messageGroup', $data)) {
            $object->messageGroup = null;
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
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
        if (array_key_exists('causationId', get_object_vars($data)) && null !== ($data->causationId ?? null)) {
            $dataArray['causationId'] = $data->causationId;
        }
        if (array_key_exists('contentType', get_object_vars($data)) && null !== ($data->contentType ?? null)) {
            $dataArray['contentType'] = $data->contentType;
        }
        if (array_key_exists('correlationId', get_object_vars($data)) && null !== ($data->correlationId ?? null)) {
            $dataArray['correlationId'] = $data->correlationId;
        }
        if (null !== ($data->dedupId ?? null)) {
            $dataArray['dedupId'] = $data->dedupId;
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
        if (null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\Event::class => false];
    }
}