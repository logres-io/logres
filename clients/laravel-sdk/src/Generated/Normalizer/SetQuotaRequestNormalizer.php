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
class SetQuotaRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SetQuotaRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SetQuotaRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SetQuotaRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SetQuotaRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
            unset($data['clientId']);
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
            unset($data['clientId']);
        }
        if (\array_key_exists('meter', $data) && $data['meter'] !== null) {
            $object->meter = $data['meter'];
            unset($data['meter']);
        }
        elseif (\array_key_exists('meter', $data)) {
            $object->meter = null;
            unset($data['meter']);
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
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->meter ?? null)) {
            $dataArray['meter'] = $data->meter;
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
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SetQuotaRequest::class => false];
    }
}