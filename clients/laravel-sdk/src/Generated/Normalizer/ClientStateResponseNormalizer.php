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
class ClientStateResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ClientStateResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ClientStateResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ClientStateResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ClientStateResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('enabled', $data) && \is_int($data['enabled'])) {
            $data['enabled'] = (bool) $data['enabled'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('enabled', $data) && $data['enabled'] !== null) {
            $object->enabled = $data['enabled'];
        }
        elseif (\array_key_exists('enabled', $data)) {
            $object->enabled = null;
        }
        if (\array_key_exists('entitledAt', $data) && $data['entitledAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['entitledAt']);
            if (false === $date) {
                if (is_string($data['entitledAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['entitledAt'])) {
                    try {
                        $date = new \DateTime($data['entitledAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['entitledAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['entitledAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->entitledAt = $date;
        }
        elseif (\array_key_exists('entitledAt', $data)) {
            $object->entitledAt = null;
        }
        if (\array_key_exists('identifier', $data) && $data['identifier'] !== null) {
            $object->identifier = $data['identifier'];
        }
        elseif (\array_key_exists('identifier', $data)) {
            $object->identifier = null;
        }
        if (\array_key_exists('offboarding', $data) && $data['offboarding'] !== null) {
            $object->offboarding = $this->denormalizer->denormalize($data['offboarding'], \Logres\Generated\Model\ClientStateOffboarding::class, 'json', $context);
        }
        elseif (\array_key_exists('offboarding', $data)) {
            $object->offboarding = null;
        }
        if (\array_key_exists('revision', $data) && $data['revision'] !== null) {
            $object->revision = $data['revision'];
        }
        elseif (\array_key_exists('revision', $data)) {
            $object->revision = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->enabled ?? null)) {
            $dataArray['enabled'] = $data->enabled;
        }
        if (null !== ($data->entitledAt ?? null)) {
            $dataArray['entitledAt'] = $data->entitledAt->format('000000' === $data->entitledAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->identifier ?? null)) {
            $dataArray['identifier'] = $data->identifier;
        }
        if (array_key_exists('offboarding', get_object_vars($data)) && null !== ($data->offboarding ?? null)) {
            $normalized = $this->normalizer->normalize($data->offboarding, 'json', $context);
            $dataArray['offboarding'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->revision ?? null)) {
            $dataArray['revision'] = $data->revision;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ClientStateResponse::class => false];
    }
}