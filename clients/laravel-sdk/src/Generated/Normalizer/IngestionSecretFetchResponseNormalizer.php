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
class IngestionSecretFetchResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\IngestionSecretFetchResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\IngestionSecretFetchResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\IngestionSecretFetchResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\IngestionSecretFetchResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('fetchCount', $data) && $data['fetchCount'] !== null) {
            $object->fetchCount = $data['fetchCount'];
        }
        elseif (\array_key_exists('fetchCount', $data)) {
            $object->fetchCount = null;
        }
        if (\array_key_exists('lastFetchedAt', $data) && $data['lastFetchedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastFetchedAt']);
            if (false === $date) {
                if (is_string($data['lastFetchedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastFetchedAt'])) {
                    try {
                        $date = new \DateTime($data['lastFetchedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastFetchedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastFetchedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastFetchedAt = $date;
        }
        elseif (\array_key_exists('lastFetchedAt', $data)) {
            $object->lastFetchedAt = null;
        }
        if (\array_key_exists('principalId', $data) && $data['principalId'] !== null) {
            $object->principalId = $data['principalId'];
        }
        elseif (\array_key_exists('principalId', $data)) {
            $object->principalId = null;
        }
        if (\array_key_exists('runtimeId', $data) && $data['runtimeId'] !== null) {
            $object->runtimeId = $data['runtimeId'];
        }
        elseif (\array_key_exists('runtimeId', $data)) {
            $object->runtimeId = null;
        }
        if (\array_key_exists('version', $data) && $data['version'] !== null) {
            $object->version = $data['version'];
        }
        elseif (\array_key_exists('version', $data)) {
            $object->version = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->fetchCount ?? null)) {
            $dataArray['fetchCount'] = $data->fetchCount;
        }
        if (null !== ($data->lastFetchedAt ?? null)) {
            $dataArray['lastFetchedAt'] = $data->lastFetchedAt->format('000000' === $data->lastFetchedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('principalId', get_object_vars($data)) && null !== ($data->principalId ?? null)) {
            $dataArray['principalId'] = $data->principalId;
        }
        if (null !== ($data->runtimeId ?? null)) {
            $dataArray['runtimeId'] = $data->runtimeId;
        }
        if (null !== ($data->version ?? null)) {
            $dataArray['version'] = $data->version;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\IngestionSecretFetchResponse::class => false];
    }
}