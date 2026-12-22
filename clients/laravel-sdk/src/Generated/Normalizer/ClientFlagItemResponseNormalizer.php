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
class ClientFlagItemResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ClientFlagItemResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ClientFlagItemResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ClientFlagItemResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ClientFlagItemResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('inCode', $data) && \is_int($data['inCode'])) {
            $data['inCode'] = (bool) $data['inCode'];
        }
        if (\array_key_exists('killed', $data) && \is_int($data['killed'])) {
            $data['killed'] = (bool) $data['killed'];
        }
        if (\array_key_exists('allowedValues', $data) && $data['allowedValues'] !== null) {
            $values = [];
            foreach ($data['allowedValues'] as $value) {
                $values[] = $value;
            }
            $object->allowedValues = $values;
        }
        elseif (\array_key_exists('allowedValues', $data)) {
            $object->allowedValues = null;
        }
        if (\array_key_exists('applicationCode', $data) && $data['applicationCode'] !== null) {
            $object->applicationCode = $data['applicationCode'];
        }
        elseif (\array_key_exists('applicationCode', $data)) {
            $object->applicationCode = null;
        }
        if (\array_key_exists('applicationId', $data) && $data['applicationId'] !== null) {
            $object->applicationId = $data['applicationId'];
        }
        elseif (\array_key_exists('applicationId', $data)) {
            $object->applicationId = null;
        }
        if (\array_key_exists('codeDefault', $data) && $data['codeDefault'] !== null) {
            $object->codeDefault = $data['codeDefault'];
        }
        elseif (\array_key_exists('codeDefault', $data)) {
            $object->codeDefault = null;
        }
        if (\array_key_exists('defaultOverride', $data) && $data['defaultOverride'] !== null) {
            $object->defaultOverride = $data['defaultOverride'];
        }
        elseif (\array_key_exists('defaultOverride', $data)) {
            $object->defaultOverride = null;
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
        }
        if (\array_key_exists('effectiveReason', $data) && $data['effectiveReason'] !== null) {
            $object->effectiveReason = $data['effectiveReason'];
        }
        elseif (\array_key_exists('effectiveReason', $data)) {
            $object->effectiveReason = null;
        }
        if (\array_key_exists('effectiveValue', $data) && $data['effectiveValue'] !== null) {
            $object->effectiveValue = $data['effectiveValue'];
        }
        elseif (\array_key_exists('effectiveValue', $data)) {
            $object->effectiveValue = null;
        }
        if (\array_key_exists('governance', $data) && $data['governance'] !== null) {
            $object->governance = $data['governance'];
        }
        elseif (\array_key_exists('governance', $data)) {
            $object->governance = null;
        }
        if (\array_key_exists('inCode', $data) && $data['inCode'] !== null) {
            $object->inCode = $data['inCode'];
        }
        elseif (\array_key_exists('inCode', $data)) {
            $object->inCode = null;
        }
        if (\array_key_exists('key', $data) && $data['key'] !== null) {
            $object->key = $data['key'];
        }
        elseif (\array_key_exists('key', $data)) {
            $object->key = null;
        }
        if (\array_key_exists('killed', $data) && $data['killed'] !== null) {
            $object->killed = $data['killed'];
        }
        elseif (\array_key_exists('killed', $data)) {
            $object->killed = null;
        }
        if (\array_key_exists('lifecycle', $data) && $data['lifecycle'] !== null) {
            $object->lifecycle = $data['lifecycle'];
        }
        elseif (\array_key_exists('lifecycle', $data)) {
            $object->lifecycle = null;
        }
        if (\array_key_exists('override', $data) && $data['override'] !== null) {
            $object->override = $this->denormalizer->denormalize($data['override'], \Logres\Generated\Model\ClientOverrideResponse::class, 'json', $context);
        }
        elseif (\array_key_exists('override', $data)) {
            $object->override = null;
        }
        if (\array_key_exists('valueType', $data) && $data['valueType'] !== null) {
            $object->valueType = $data['valueType'];
        }
        elseif (\array_key_exists('valueType', $data)) {
            $object->valueType = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->allowedValues ?? null)) {
            $values = [];
            foreach ($data->allowedValues as $value) {
                $values[] = $value;
            }
            $dataArray['allowedValues'] = $values;
        }
        if (null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (null !== ($data->codeDefault ?? null)) {
            $dataArray['codeDefault'] = $data->codeDefault;
        }
        if (null !== ($data->defaultOverride ?? null)) {
            $dataArray['defaultOverride'] = $data->defaultOverride;
        }
        if (null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (null !== ($data->effectiveReason ?? null)) {
            $dataArray['effectiveReason'] = $data->effectiveReason;
        }
        if (null !== ($data->effectiveValue ?? null)) {
            $dataArray['effectiveValue'] = $data->effectiveValue;
        }
        if (null !== ($data->governance ?? null)) {
            $dataArray['governance'] = $data->governance;
        }
        if (null !== ($data->inCode ?? null)) {
            $dataArray['inCode'] = $data->inCode;
        }
        if (null !== ($data->key ?? null)) {
            $dataArray['key'] = $data->key;
        }
        if (null !== ($data->killed ?? null)) {
            $dataArray['killed'] = $data->killed;
        }
        if (null !== ($data->lifecycle ?? null)) {
            $dataArray['lifecycle'] = $data->lifecycle;
        }
        if (array_key_exists('override', get_object_vars($data)) && null !== ($data->override ?? null)) {
            $normalized = $this->normalizer->normalize($data->override, 'json', $context);
            $dataArray['override'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->valueType ?? null)) {
            $dataArray['valueType'] = $data->valueType;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ClientFlagItemResponse::class => false];
    }
}