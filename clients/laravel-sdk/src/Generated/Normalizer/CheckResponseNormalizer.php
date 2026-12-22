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
class CheckResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CheckResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CheckResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CheckResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CheckResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('meter', $data) && $data['meter'] !== null) {
            $object->meter = $data['meter'];
        }
        elseif (\array_key_exists('meter', $data)) {
            $object->meter = null;
        }
        if (\array_key_exists('outcome', $data) && $data['outcome'] !== null) {
            $object->outcome = $data['outcome'];
        }
        elseif (\array_key_exists('outcome', $data)) {
            $object->outcome = null;
        }
        if (\array_key_exists('quantity', $data) && $data['quantity'] !== null) {
            $object->quantity = $data['quantity'];
        }
        elseif (\array_key_exists('quantity', $data)) {
            $object->quantity = null;
        }
        if (\array_key_exists('quota', $data) && $data['quota'] !== null) {
            $object->quota = $data['quota'];
        }
        elseif (\array_key_exists('quota', $data)) {
            $object->quota = null;
        }
        if (\array_key_exists('remaining', $data) && $data['remaining'] !== null) {
            $object->remaining = $data['remaining'];
        }
        elseif (\array_key_exists('remaining', $data)) {
            $object->remaining = null;
        }
        if (\array_key_exists('used', $data) && $data['used'] !== null) {
            $object->used = $data['used'];
        }
        elseif (\array_key_exists('used', $data)) {
            $object->used = null;
        }
        if (\array_key_exists('window', $data) && $data['window'] !== null) {
            $object->window = $data['window'];
        }
        elseif (\array_key_exists('window', $data)) {
            $object->window = null;
        }
        if (\array_key_exists('windowEndsAt', $data) && $data['windowEndsAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['windowEndsAt']);
            if (false === $date) {
                if (is_string($data['windowEndsAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['windowEndsAt'])) {
                    try {
                        $date = new \DateTime($data['windowEndsAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['windowEndsAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['windowEndsAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->windowEndsAt = $date;
        }
        elseif (\array_key_exists('windowEndsAt', $data)) {
            $object->windowEndsAt = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->meter ?? null)) {
            $dataArray['meter'] = $data->meter;
        }
        if (null !== ($data->outcome ?? null)) {
            $dataArray['outcome'] = $data->outcome;
        }
        if (null !== ($data->quantity ?? null)) {
            $dataArray['quantity'] = $data->quantity;
        }
        if (array_key_exists('quota', get_object_vars($data)) && null !== ($data->quota ?? null)) {
            $dataArray['quota'] = $data->quota;
        }
        if (array_key_exists('remaining', get_object_vars($data)) && null !== ($data->remaining ?? null)) {
            $dataArray['remaining'] = $data->remaining;
        }
        if (array_key_exists('used', get_object_vars($data)) && null !== ($data->used ?? null)) {
            $dataArray['used'] = $data->used;
        }
        if (array_key_exists('window', get_object_vars($data)) && null !== ($data->window ?? null)) {
            $dataArray['window'] = $data->window;
        }
        if (array_key_exists('windowEndsAt', get_object_vars($data)) && null !== ($data->windowEndsAt ?? null)) {
            $dataArray['windowEndsAt'] = $data->windowEndsAt->format('000000' === $data->windowEndsAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CheckResponse::class => false];
    }
}