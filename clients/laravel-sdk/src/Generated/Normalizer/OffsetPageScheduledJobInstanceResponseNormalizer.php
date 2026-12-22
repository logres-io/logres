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
class OffsetPageScheduledJobInstanceResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\OffsetPageScheduledJobInstanceResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\OffsetPageScheduledJobInstanceResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\OffsetPageScheduledJobInstanceResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\OffsetPageScheduledJobInstanceResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('data', $data) && $data['data'] !== null) {
            $values = [];
            foreach ($data['data'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\ScheduledJobInstanceResponse::class, 'json', $context);
            }
            $object->data = $values;
        }
        elseif (\array_key_exists('data', $data)) {
            $object->data = null;
        }
        if (\array_key_exists('page', $data) && $data['page'] !== null) {
            $object->page = $data['page'];
        }
        elseif (\array_key_exists('page', $data)) {
            $object->page = null;
        }
        if (\array_key_exists('size', $data) && $data['size'] !== null) {
            $object->size = $data['size'];
        }
        elseif (\array_key_exists('size', $data)) {
            $object->size = null;
        }
        if (\array_key_exists('total', $data) && $data['total'] !== null) {
            $object->total = $data['total'];
        }
        elseif (\array_key_exists('total', $data)) {
            $object->total = null;
        }
        if (\array_key_exists('total_pages', $data) && $data['total_pages'] !== null) {
            $object->totalPages = $data['total_pages'];
        }
        elseif (\array_key_exists('total_pages', $data)) {
            $object->totalPages = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->data ?? null)) {
            $values = [];
            foreach ($data->data as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['data'] = $values;
        }
        if (null !== ($data->page ?? null)) {
            $dataArray['page'] = $data->page;
        }
        if (null !== ($data->size ?? null)) {
            $dataArray['size'] = $data->size;
        }
        if (null !== ($data->total ?? null)) {
            $dataArray['total'] = $data->total;
        }
        if (null !== ($data->totalPages ?? null)) {
            $dataArray['total_pages'] = $data->totalPages;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\OffsetPageScheduledJobInstanceResponse::class => false];
    }
}