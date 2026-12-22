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
class UsageItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\UsageItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\UsageItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\UsageItem();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\UsageItem::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('clientCode', $data) && $data['clientCode'] !== null) {
            $object->clientCode = $data['clientCode'];
            unset($data['clientCode']);
        }
        elseif (\array_key_exists('clientCode', $data)) {
            $object->clientCode = null;
            unset($data['clientCode']);
        }
        if (\array_key_exists('correlationId', $data) && $data['correlationId'] !== null) {
            $object->correlationId = $data['correlationId'];
            unset($data['correlationId']);
        }
        elseif (\array_key_exists('correlationId', $data)) {
            $object->correlationId = null;
            unset($data['correlationId']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('meter', $data) && $data['meter'] !== null) {
            $object->meter = $data['meter'];
            unset($data['meter']);
        }
        elseif (\array_key_exists('meter', $data)) {
            $object->meter = null;
            unset($data['meter']);
        }
        if (\array_key_exists('occurredAt', $data) && $data['occurredAt'] !== null) {
            $object->occurredAt = $data['occurredAt'];
            unset($data['occurredAt']);
        }
        elseif (\array_key_exists('occurredAt', $data)) {
            $object->occurredAt = null;
            unset($data['occurredAt']);
        }
        if (\array_key_exists('quantity', $data) && $data['quantity'] !== null) {
            $object->quantity = $data['quantity'];
            unset($data['quantity']);
        }
        elseif (\array_key_exists('quantity', $data)) {
            $object->quantity = null;
            unset($data['quantity']);
        }
        if (\array_key_exists('reference', $data) && $data['reference'] !== null) {
            $object->reference = $data['reference'];
            unset($data['reference']);
        }
        elseif (\array_key_exists('reference', $data)) {
            $object->reference = null;
            unset($data['reference']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('clientCode', get_object_vars($data)) && null !== ($data->clientCode ?? null)) {
            $dataArray['clientCode'] = $data->clientCode;
        }
        if (array_key_exists('correlationId', get_object_vars($data)) && null !== ($data->correlationId ?? null)) {
            $dataArray['correlationId'] = $data->correlationId;
        }
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('meter', get_object_vars($data)) && null !== ($data->meter ?? null)) {
            $dataArray['meter'] = $data->meter;
        }
        if (array_key_exists('occurredAt', get_object_vars($data)) && null !== ($data->occurredAt ?? null)) {
            $dataArray['occurredAt'] = $data->occurredAt;
        }
        if (array_key_exists('quantity', get_object_vars($data)) && null !== ($data->quantity ?? null)) {
            $dataArray['quantity'] = $data->quantity;
        }
        if (array_key_exists('reference', get_object_vars($data)) && null !== ($data->reference ?? null)) {
            $dataArray['reference'] = $data->reference;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\UsageItem::class => false];
    }
}