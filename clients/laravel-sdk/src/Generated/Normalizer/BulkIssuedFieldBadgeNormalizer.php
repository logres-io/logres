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
class BulkIssuedFieldBadgeNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\BulkIssuedFieldBadge::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\BulkIssuedFieldBadge::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\BulkIssuedFieldBadge();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\BulkIssuedFieldBadge::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('badge', $data) && $data['badge'] !== null) {
            $object->badge = $this->denormalizer->denormalize($data['badge'], \Logres\Generated\Model\FieldBadgeResponse::class, 'json', $context);
        }
        elseif (\array_key_exists('badge', $data)) {
            $object->badge = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('token', $data) && $data['token'] !== null) {
            $object->token = $data['token'];
        }
        elseif (\array_key_exists('token', $data)) {
            $object->token = null;
        }
        if (\array_key_exists('workerCode', $data) && $data['workerCode'] !== null) {
            $object->workerCode = $data['workerCode'];
        }
        elseif (\array_key_exists('workerCode', $data)) {
            $object->workerCode = null;
        }
        if (\array_key_exists('workerId', $data) && $data['workerId'] !== null) {
            $object->workerId = $data['workerId'];
        }
        elseif (\array_key_exists('workerId', $data)) {
            $object->workerId = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->badge ?? null)) {
            $normalized = $this->normalizer->normalize($data->badge, 'json', $context);
            $dataArray['badge'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (null !== ($data->token ?? null)) {
            $dataArray['token'] = $data->token;
        }
        if (null !== ($data->workerCode ?? null)) {
            $dataArray['workerCode'] = $data->workerCode;
        }
        if (null !== ($data->workerId ?? null)) {
            $dataArray['workerId'] = $data->workerId;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\BulkIssuedFieldBadge::class => false];
    }
}