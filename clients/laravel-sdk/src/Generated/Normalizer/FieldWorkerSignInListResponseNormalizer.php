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
class FieldWorkerSignInListResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldWorkerSignInListResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldWorkerSignInListResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldWorkerSignInListResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldWorkerSignInListResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('page', $data) && $data['page'] !== null) {
            $object->page = $data['page'];
        }
        elseif (\array_key_exists('page', $data)) {
            $object->page = null;
        }
        if (\array_key_exists('signIns', $data) && $data['signIns'] !== null) {
            $values = [];
            foreach ($data['signIns'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Logres\Generated\Model\FieldWorkerSignInResponse::class, 'json', $context);
            }
            $object->signIns = $values;
        }
        elseif (\array_key_exists('signIns', $data)) {
            $object->signIns = null;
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
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->page ?? null)) {
            $dataArray['page'] = $data->page;
        }
        if (null !== ($data->signIns ?? null)) {
            $values = [];
            foreach ($data->signIns as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['signIns'] = $values;
        }
        if (null !== ($data->size ?? null)) {
            $dataArray['size'] = $data->size;
        }
        if (null !== ($data->total ?? null)) {
            $dataArray['total'] = $data->total;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldWorkerSignInListResponse::class => false];
    }
}