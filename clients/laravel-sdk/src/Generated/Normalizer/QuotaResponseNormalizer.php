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
class QuotaResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\QuotaResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\QuotaResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\QuotaResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\QuotaResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('clientIdentifier', $data) && $data['clientIdentifier'] !== null) {
            $object->clientIdentifier = $data['clientIdentifier'];
        }
        elseif (\array_key_exists('clientIdentifier', $data)) {
            $object->clientIdentifier = null;
        }
        if (\array_key_exists('clientName', $data) && $data['clientName'] !== null) {
            $object->clientName = $data['clientName'];
        }
        elseif (\array_key_exists('clientName', $data)) {
            $object->clientName = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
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
        if (\array_key_exists('perDay', $data) && $data['perDay'] !== null) {
            $object->perDay = $data['perDay'];
        }
        elseif (\array_key_exists('perDay', $data)) {
            $object->perDay = null;
        }
        if (\array_key_exists('perHour', $data) && $data['perHour'] !== null) {
            $object->perHour = $data['perHour'];
        }
        elseif (\array_key_exists('perHour', $data)) {
            $object->perHour = null;
        }
        if (\array_key_exists('perMonth', $data) && $data['perMonth'] !== null) {
            $object->perMonth = $data['perMonth'];
        }
        elseif (\array_key_exists('perMonth', $data)) {
            $object->perMonth = null;
        }
        if (\array_key_exists('unit', $data) && $data['unit'] !== null) {
            $object->unit = $data['unit'];
        }
        elseif (\array_key_exists('unit', $data)) {
            $object->unit = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        if (\array_key_exists('updatedBy', $data) && $data['updatedBy'] !== null) {
            $object->updatedBy = $data['updatedBy'];
        }
        elseif (\array_key_exists('updatedBy', $data)) {
            $object->updatedBy = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->clientIdentifier ?? null)) {
            $dataArray['clientIdentifier'] = $data->clientIdentifier;
        }
        if (null !== ($data->clientName ?? null)) {
            $dataArray['clientName'] = $data->clientName;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->meter ?? null)) {
            $dataArray['meter'] = $data->meter;
        }
        if (null !== ($data->meterName ?? null)) {
            $dataArray['meterName'] = $data->meterName;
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
        if (null !== ($data->unit ?? null)) {
            $dataArray['unit'] = $data->unit;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('updatedBy', get_object_vars($data)) && null !== ($data->updatedBy ?? null)) {
            $dataArray['updatedBy'] = $data->updatedBy;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\QuotaResponse::class => false];
    }
}