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
class MailDomainResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\MailDomainResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\MailDomainResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\MailDomainResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\MailDomainResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ownershipFound', $data) && \is_int($data['ownershipFound'])) {
            $data['ownershipFound'] = (bool) $data['ownershipFound'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('checkedAt', $data) && $data['checkedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['checkedAt']);
            if (false === $date) {
                if (is_string($data['checkedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['checkedAt'])) {
                    try {
                        $date = new \DateTime($data['checkedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['checkedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['checkedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->checkedAt = $date;
        }
        elseif (\array_key_exists('checkedAt', $data)) {
            $object->checkedAt = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('domain', $data) && $data['domain'] !== null) {
            $object->domain = $data['domain'];
        }
        elseif (\array_key_exists('domain', $data)) {
            $object->domain = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('ownershipFound', $data) && $data['ownershipFound'] !== null) {
            $object->ownershipFound = $data['ownershipFound'];
        }
        elseif (\array_key_exists('ownershipFound', $data)) {
            $object->ownershipFound = null;
        }
        if (\array_key_exists('providers', $data) && $data['providers'] !== null) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['providers'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->providers = $values;
        }
        elseif (\array_key_exists('providers', $data)) {
            $object->providers = null;
        }
        if (\array_key_exists('records', $data) && $data['records'] !== null) {
            $values_1 = [];
            foreach ($data['records'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Logres\Generated\Model\DNSRecord::class, 'json', $context);
            }
            $object->records = $values_1;
        }
        elseif (\array_key_exists('records', $data)) {
            $object->records = null;
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $object->status = $data['status'];
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
        }
        if (\array_key_exists('verifiedAt', $data) && $data['verifiedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['verifiedAt']);
            if (false === $date_1) {
                if (is_string($data['verifiedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['verifiedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['verifiedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['verifiedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['verifiedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->verifiedAt = $date_1;
        }
        elseif (\array_key_exists('verifiedAt', $data)) {
            $object->verifiedAt = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('checkedAt', get_object_vars($data)) && null !== ($data->checkedAt ?? null)) {
            $dataArray['checkedAt'] = $data->checkedAt->format('000000' === $data->checkedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->domain ?? null)) {
            $dataArray['domain'] = $data->domain;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->ownershipFound ?? null)) {
            $dataArray['ownershipFound'] = $data->ownershipFound;
        }
        if (null !== ($data->providers ?? null)) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->providers as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['providers'] = $values;
        }
        if (null !== ($data->records ?? null)) {
            $values_1 = [];
            foreach ($data->records as $value_1) {
                $normalized = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['records'] = $values_1;
        }
        if (null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (array_key_exists('verifiedAt', get_object_vars($data)) && null !== ($data->verifiedAt ?? null)) {
            $dataArray['verifiedAt'] = $data->verifiedAt->format('000000' === $data->verifiedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\MailDomainResponse::class => false];
    }
}