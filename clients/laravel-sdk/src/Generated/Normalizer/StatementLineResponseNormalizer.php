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
class StatementLineResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\StatementLineResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\StatementLineResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\StatementLineResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\StatementLineResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('adjustmentQuantity', $data) && $data['adjustmentQuantity'] !== null) {
            $object->adjustmentQuantity = $data['adjustmentQuantity'];
        }
        elseif (\array_key_exists('adjustmentQuantity', $data)) {
            $object->adjustmentQuantity = null;
        }
        if (\array_key_exists('adjustments', $data) && $data['adjustments'] !== null) {
            $object->adjustments = $data['adjustments'];
        }
        elseif (\array_key_exists('adjustments', $data)) {
            $object->adjustments = null;
        }
        if (\array_key_exists('applicationCode', $data) && $data['applicationCode'] !== null) {
            $object->applicationCode = $data['applicationCode'];
        }
        elseif (\array_key_exists('applicationCode', $data)) {
            $object->applicationCode = null;
        }
        if (\array_key_exists('entries', $data) && $data['entries'] !== null) {
            $object->entries = $data['entries'];
        }
        elseif (\array_key_exists('entries', $data)) {
            $object->entries = null;
        }
        if (\array_key_exists('lateEntries', $data) && $data['lateEntries'] !== null) {
            $object->lateEntries = $data['lateEntries'];
        }
        elseif (\array_key_exists('lateEntries', $data)) {
            $object->lateEntries = null;
        }
        if (\array_key_exists('lateQuantity', $data) && $data['lateQuantity'] !== null) {
            $object->lateQuantity = $data['lateQuantity'];
        }
        elseif (\array_key_exists('lateQuantity', $data)) {
            $object->lateQuantity = null;
        }
        if (\array_key_exists('meter', $data) && $data['meter'] !== null) {
            $object->meter = $data['meter'];
        }
        elseif (\array_key_exists('meter', $data)) {
            $object->meter = null;
        }
        if (\array_key_exists('meterName', $data) && $data['meterName'] !== null) {
            $object->meterName = $data['meterName'];
        }
        elseif (\array_key_exists('meterName', $data)) {
            $object->meterName = null;
        }
        if (\array_key_exists('quantity', $data) && $data['quantity'] !== null) {
            $object->quantity = $data['quantity'];
        }
        elseif (\array_key_exists('quantity', $data)) {
            $object->quantity = null;
        }
        if (\array_key_exists('subdomain', $data) && $data['subdomain'] !== null) {
            $object->subdomain = $data['subdomain'];
        }
        elseif (\array_key_exists('subdomain', $data)) {
            $object->subdomain = null;
        }
        if (\array_key_exists('unit', $data) && $data['unit'] !== null) {
            $object->unit = $data['unit'];
        }
        elseif (\array_key_exists('unit', $data)) {
            $object->unit = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->adjustmentQuantity ?? null)) {
            $dataArray['adjustmentQuantity'] = $data->adjustmentQuantity;
        }
        if (null !== ($data->adjustments ?? null)) {
            $dataArray['adjustments'] = $data->adjustments;
        }
        if (null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (null !== ($data->entries ?? null)) {
            $dataArray['entries'] = $data->entries;
        }
        if (null !== ($data->lateEntries ?? null)) {
            $dataArray['lateEntries'] = $data->lateEntries;
        }
        if (null !== ($data->lateQuantity ?? null)) {
            $dataArray['lateQuantity'] = $data->lateQuantity;
        }
        if (null !== ($data->meter ?? null)) {
            $dataArray['meter'] = $data->meter;
        }
        if (null !== ($data->meterName ?? null)) {
            $dataArray['meterName'] = $data->meterName;
        }
        if (null !== ($data->quantity ?? null)) {
            $dataArray['quantity'] = $data->quantity;
        }
        if (null !== ($data->subdomain ?? null)) {
            $dataArray['subdomain'] = $data->subdomain;
        }
        if (null !== ($data->unit ?? null)) {
            $dataArray['unit'] = $data->unit;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\StatementLineResponse::class => false];
    }
}