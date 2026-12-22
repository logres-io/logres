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
class SetMailLimitRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SetMailLimitRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SetMailLimitRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SetMailLimitRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SetMailLimitRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('action', $data) && $data['action'] !== null) {
            $object->action = $data['action'];
            unset($data['action']);
        }
        elseif (\array_key_exists('action', $data)) {
            $object->action = null;
            unset($data['action']);
        }
        if (\array_key_exists('applicationCode', $data) && $data['applicationCode'] !== null) {
            $object->applicationCode = $data['applicationCode'];
            unset($data['applicationCode']);
        }
        elseif (\array_key_exists('applicationCode', $data)) {
            $object->applicationCode = null;
            unset($data['applicationCode']);
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
            unset($data['clientId']);
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
            unset($data['clientId']);
        }
        if (\array_key_exists('level', $data) && $data['level'] !== null) {
            $object->level = $data['level'];
            unset($data['level']);
        }
        elseif (\array_key_exists('level', $data)) {
            $object->level = null;
            unset($data['level']);
        }
        if (\array_key_exists('perDay', $data) && $data['perDay'] !== null) {
            $object->perDay = $data['perDay'];
            unset($data['perDay']);
        }
        elseif (\array_key_exists('perDay', $data)) {
            $object->perDay = null;
            unset($data['perDay']);
        }
        if (\array_key_exists('perHour', $data) && $data['perHour'] !== null) {
            $object->perHour = $data['perHour'];
            unset($data['perHour']);
        }
        elseif (\array_key_exists('perHour', $data)) {
            $object->perHour = null;
            unset($data['perHour']);
        }
        if (\array_key_exists('perMonth', $data) && $data['perMonth'] !== null) {
            $object->perMonth = $data['perMonth'];
            unset($data['perMonth']);
        }
        elseif (\array_key_exists('perMonth', $data)) {
            $object->perMonth = null;
            unset($data['perMonth']);
        }
        if (\array_key_exists('subdomain', $data) && $data['subdomain'] !== null) {
            $object->subdomain = $data['subdomain'];
            unset($data['subdomain']);
        }
        elseif (\array_key_exists('subdomain', $data)) {
            $object->subdomain = null;
            unset($data['subdomain']);
        }
        if (\array_key_exists('typeCode', $data) && $data['typeCode'] !== null) {
            $object->typeCode = $data['typeCode'];
            unset($data['typeCode']);
        }
        elseif (\array_key_exists('typeCode', $data)) {
            $object->typeCode = null;
            unset($data['typeCode']);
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
        if (array_key_exists('action', get_object_vars($data)) && null !== ($data->action ?? null)) {
            $dataArray['action'] = $data->action;
        }
        if (array_key_exists('applicationCode', get_object_vars($data)) && null !== ($data->applicationCode ?? null)) {
            $dataArray['applicationCode'] = $data->applicationCode;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->level ?? null)) {
            $dataArray['level'] = $data->level;
        }
        if (array_key_exists('perDay', get_object_vars($data)) && null !== ($data->perDay ?? null)) {
            $dataArray['perDay'] = $data->perDay;
        }
        if (array_key_exists('perHour', get_object_vars($data)) && null !== ($data->perHour ?? null)) {
            $dataArray['perHour'] = $data->perHour;
        }
        if (array_key_exists('perMonth', get_object_vars($data)) && null !== ($data->perMonth ?? null)) {
            $dataArray['perMonth'] = $data->perMonth;
        }
        if (array_key_exists('subdomain', get_object_vars($data)) && null !== ($data->subdomain ?? null)) {
            $dataArray['subdomain'] = $data->subdomain;
        }
        if (array_key_exists('typeCode', get_object_vars($data)) && null !== ($data->typeCode ?? null)) {
            $dataArray['typeCode'] = $data->typeCode;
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
        return [\Logres\Generated\Model\SetMailLimitRequest::class => false];
    }
}