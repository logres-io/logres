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
class VersionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\Version::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\Version::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\Version();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\Version::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('abi', $data) && $data['abi'] !== null) {
            $object->abi = $data['abi'];
        }
        elseif (\array_key_exists('abi', $data)) {
            $object->abi = null;
        }
        if (\array_key_exists('describe', $data) && $data['describe'] !== null) {
            $object->describe = $data['describe'];
        }
        elseif (\array_key_exists('describe', $data)) {
            $object->describe = null;
        }
        if (\array_key_exists('digest', $data) && $data['digest'] !== null) {
            $object->digest = $data['digest'];
        }
        elseif (\array_key_exists('digest', $data)) {
            $object->digest = null;
        }
        if (\array_key_exists('number', $data) && $data['number'] !== null) {
            $object->number = $data['number'];
        }
        elseif (\array_key_exists('number', $data)) {
            $object->number = null;
        }
        if (\array_key_exists('roles', $data) && $data['roles'] !== null) {
            $values = [];
            foreach ($data['roles'] as $value) {
                $values[] = $value;
            }
            $object->roles = $values;
        }
        elseif (\array_key_exists('roles', $data)) {
            $object->roles = null;
        }
        if (\array_key_exists('runtime', $data) && $data['runtime'] !== null) {
            $object->runtime = $data['runtime'];
        }
        elseif (\array_key_exists('runtime', $data)) {
            $object->runtime = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->abi ?? null)) {
            $dataArray['abi'] = $data->abi;
        }
        if (null !== ($data->describe ?? null)) {
            $dataArray['describe'] = $data->describe;
        }
        if (null !== ($data->digest ?? null)) {
            $dataArray['digest'] = $data->digest;
        }
        if (null !== ($data->number ?? null)) {
            $dataArray['number'] = $data->number;
        }
        if (null !== ($data->roles ?? null)) {
            $values = [];
            foreach ($data->roles as $value) {
                $values[] = $value;
            }
            $dataArray['roles'] = $values;
        }
        if (array_key_exists('runtime', get_object_vars($data)) && null !== ($data->runtime ?? null)) {
            $dataArray['runtime'] = $data->runtime;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\Version::class => false];
    }
}