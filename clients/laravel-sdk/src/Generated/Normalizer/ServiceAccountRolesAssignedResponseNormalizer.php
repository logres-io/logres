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
class ServiceAccountRolesAssignedResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ServiceAccountRolesAssignedResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ServiceAccountRolesAssignedResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ServiceAccountRolesAssignedResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ServiceAccountRolesAssignedResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('addedRoles', $data) && $data['addedRoles'] !== null) {
            $values = [];
            foreach ($data['addedRoles'] as $value) {
                $values[] = $value;
            }
            $object->addedRoles = $values;
        }
        elseif (\array_key_exists('addedRoles', $data)) {
            $object->addedRoles = null;
        }
        if (\array_key_exists('removedRoles', $data) && $data['removedRoles'] !== null) {
            $values_1 = [];
            foreach ($data['removedRoles'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->removedRoles = $values_1;
        }
        elseif (\array_key_exists('removedRoles', $data)) {
            $object->removedRoles = null;
        }
        if (\array_key_exists('roles', $data) && $data['roles'] !== null) {
            $values_2 = [];
            foreach ($data['roles'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Logres\Generated\Model\RoleAssignmentDTO::class, 'json', $context);
            }
            $object->roles = $values_2;
        }
        elseif (\array_key_exists('roles', $data)) {
            $object->roles = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->addedRoles ?? null)) {
            $values = [];
            foreach ($data->addedRoles as $value) {
                $values[] = $value;
            }
            $dataArray['addedRoles'] = $values;
        }
        if (null !== ($data->removedRoles ?? null)) {
            $values_1 = [];
            foreach ($data->removedRoles as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['removedRoles'] = $values_1;
        }
        if (null !== ($data->roles ?? null)) {
            $values_2 = [];
            foreach ($data->roles as $value_2) {
                $normalized = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['roles'] = $values_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ServiceAccountRolesAssignedResponse::class => false];
    }
}