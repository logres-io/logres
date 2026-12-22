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
class WiringResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\WiringResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\WiringResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\WiringResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\WiringResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('dispatchPoolCode', $data) && $data['dispatchPoolCode'] !== null) {
            $object->dispatchPoolCode = $data['dispatchPoolCode'];
        }
        elseif (\array_key_exists('dispatchPoolCode', $data)) {
            $object->dispatchPoolCode = null;
        }
        if (\array_key_exists('schedulesCreated', $data) && $data['schedulesCreated'] !== null) {
            $object->schedulesCreated = $data['schedulesCreated'];
        }
        elseif (\array_key_exists('schedulesCreated', $data)) {
            $object->schedulesCreated = null;
        }
        if (\array_key_exists('schedulesDeleted', $data) && $data['schedulesDeleted'] !== null) {
            $object->schedulesDeleted = $data['schedulesDeleted'];
        }
        elseif (\array_key_exists('schedulesDeleted', $data)) {
            $object->schedulesDeleted = null;
        }
        if (\array_key_exists('schedulesUpdated', $data) && $data['schedulesUpdated'] !== null) {
            $object->schedulesUpdated = $data['schedulesUpdated'];
        }
        elseif (\array_key_exists('schedulesUpdated', $data)) {
            $object->schedulesUpdated = null;
        }
        if (\array_key_exists('subscriptionsCreated', $data) && $data['subscriptionsCreated'] !== null) {
            $object->subscriptionsCreated = $data['subscriptionsCreated'];
        }
        elseif (\array_key_exists('subscriptionsCreated', $data)) {
            $object->subscriptionsCreated = null;
        }
        if (\array_key_exists('subscriptionsDeleted', $data) && $data['subscriptionsDeleted'] !== null) {
            $object->subscriptionsDeleted = $data['subscriptionsDeleted'];
        }
        elseif (\array_key_exists('subscriptionsDeleted', $data)) {
            $object->subscriptionsDeleted = null;
        }
        if (\array_key_exists('subscriptionsUpdated', $data) && $data['subscriptionsUpdated'] !== null) {
            $object->subscriptionsUpdated = $data['subscriptionsUpdated'];
        }
        elseif (\array_key_exists('subscriptionsUpdated', $data)) {
            $object->subscriptionsUpdated = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('dispatchPoolCode', get_object_vars($data)) && null !== ($data->dispatchPoolCode ?? null)) {
            $dataArray['dispatchPoolCode'] = $data->dispatchPoolCode;
        }
        if (array_key_exists('schedulesCreated', get_object_vars($data)) && null !== ($data->schedulesCreated ?? null)) {
            $dataArray['schedulesCreated'] = $data->schedulesCreated;
        }
        if (array_key_exists('schedulesDeleted', get_object_vars($data)) && null !== ($data->schedulesDeleted ?? null)) {
            $dataArray['schedulesDeleted'] = $data->schedulesDeleted;
        }
        if (array_key_exists('schedulesUpdated', get_object_vars($data)) && null !== ($data->schedulesUpdated ?? null)) {
            $dataArray['schedulesUpdated'] = $data->schedulesUpdated;
        }
        if (array_key_exists('subscriptionsCreated', get_object_vars($data)) && null !== ($data->subscriptionsCreated ?? null)) {
            $dataArray['subscriptionsCreated'] = $data->subscriptionsCreated;
        }
        if (array_key_exists('subscriptionsDeleted', get_object_vars($data)) && null !== ($data->subscriptionsDeleted ?? null)) {
            $dataArray['subscriptionsDeleted'] = $data->subscriptionsDeleted;
        }
        if (array_key_exists('subscriptionsUpdated', get_object_vars($data)) && null !== ($data->subscriptionsUpdated ?? null)) {
            $dataArray['subscriptionsUpdated'] = $data->subscriptionsUpdated;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\WiringResponse::class => false];
    }
}