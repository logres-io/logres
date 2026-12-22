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
class IngestionSourceKindResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\IngestionSourceKindResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\IngestionSourceKindResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\IngestionSourceKindResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\IngestionSourceKindResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('builtIn', $data) && \is_int($data['builtIn'])) {
            $data['builtIn'] = (bool) $data['builtIn'];
        }
        if (\array_key_exists('singleOwner', $data) && \is_int($data['singleOwner'])) {
            $data['singleOwner'] = (bool) $data['singleOwner'];
        }
        if (\array_key_exists('builtIn', $data) && $data['builtIn'] !== null) {
            $object->builtIn = $data['builtIn'];
        }
        elseif (\array_key_exists('builtIn', $data)) {
            $object->builtIn = null;
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
        }
        if (\array_key_exists('kind', $data) && $data['kind'] !== null) {
            $object->kind = $data['kind'];
        }
        elseif (\array_key_exists('kind', $data)) {
            $object->kind = null;
        }
        if (\array_key_exists('requiredPermission', $data) && $data['requiredPermission'] !== null) {
            $object->requiredPermission = $data['requiredPermission'];
        }
        elseif (\array_key_exists('requiredPermission', $data)) {
            $object->requiredPermission = null;
        }
        if (\array_key_exists('settings', $data) && $data['settings'] !== null) {
            $object->settings = $data['settings'];
        }
        elseif (\array_key_exists('settings', $data)) {
            $object->settings = null;
        }
        if (\array_key_exists('singleOwner', $data) && $data['singleOwner'] !== null) {
            $object->singleOwner = $data['singleOwner'];
        }
        elseif (\array_key_exists('singleOwner', $data)) {
            $object->singleOwner = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->builtIn ?? null)) {
            $dataArray['builtIn'] = $data->builtIn;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (null !== ($data->kind ?? null)) {
            $dataArray['kind'] = $data->kind;
        }
        if (array_key_exists('requiredPermission', get_object_vars($data)) && null !== ($data->requiredPermission ?? null)) {
            $dataArray['requiredPermission'] = $data->requiredPermission;
        }
        if (array_key_exists('settings', get_object_vars($data)) && null !== ($data->settings ?? null)) {
            $dataArray['settings'] = $data->settings;
        }
        if (null !== ($data->singleOwner ?? null)) {
            $dataArray['singleOwner'] = $data->singleOwner;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\IngestionSourceKindResponse::class => false];
    }
}