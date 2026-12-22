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
class RoleAssignmentDTONormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\RoleAssignmentDTO::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\RoleAssignmentDTO::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\RoleAssignmentDTO();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\RoleAssignmentDTO::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('assignedAt', $data) && $data['assignedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['assignedAt']);
            if (false === $date) {
                if (is_string($data['assignedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['assignedAt'])) {
                    try {
                        $date = new \DateTime($data['assignedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['assignedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['assignedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->assignedAt = $date;
        }
        elseif (\array_key_exists('assignedAt', $data)) {
            $object->assignedAt = null;
        }
        if (\array_key_exists('assignedBy', $data) && $data['assignedBy'] !== null) {
            $object->assignedBy = $data['assignedBy'];
        }
        elseif (\array_key_exists('assignedBy', $data)) {
            $object->assignedBy = null;
        }
        if (\array_key_exists('assignmentSource', $data) && $data['assignmentSource'] !== null) {
            $object->assignmentSource = $data['assignmentSource'];
        }
        elseif (\array_key_exists('assignmentSource', $data)) {
            $object->assignmentSource = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('roleName', $data) && $data['roleName'] !== null) {
            $object->roleName = $data['roleName'];
        }
        elseif (\array_key_exists('roleName', $data)) {
            $object->roleName = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->assignedAt ?? null)) {
            $dataArray['assignedAt'] = $data->assignedAt->format('000000' === $data->assignedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('assignedBy', get_object_vars($data)) && null !== ($data->assignedBy ?? null)) {
            $dataArray['assignedBy'] = $data->assignedBy;
        }
        if (array_key_exists('assignmentSource', get_object_vars($data)) && null !== ($data->assignmentSource ?? null)) {
            $dataArray['assignmentSource'] = $data->assignmentSource;
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->roleName ?? null)) {
            $dataArray['roleName'] = $data->roleName;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\RoleAssignmentDTO::class => false];
    }
}