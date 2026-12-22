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
class FieldPolicyBoolMemberNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldPolicyBoolMember::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldPolicyBoolMember::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldPolicyBoolMember();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldPolicyBoolMember::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('effective', $data) && \is_int($data['effective'])) {
            $data['effective'] = (bool) $data['effective'];
        }
        if (\array_key_exists('locked', $data) && \is_int($data['locked'])) {
            $data['locked'] = (bool) $data['locked'];
        }
        if (\array_key_exists('override', $data) && \is_int($data['override'])) {
            $data['override'] = (bool) $data['override'];
        }
        if (\array_key_exists('overruled', $data) && \is_int($data['overruled'])) {
            $data['overruled'] = (bool) $data['overruled'];
        }
        if (\array_key_exists('effective', $data) && $data['effective'] !== null) {
            $object->effective = $data['effective'];
        }
        elseif (\array_key_exists('effective', $data)) {
            $object->effective = null;
        }
        if (\array_key_exists('locked', $data) && $data['locked'] !== null) {
            $object->locked = $data['locked'];
        }
        elseif (\array_key_exists('locked', $data)) {
            $object->locked = null;
        }
        if (\array_key_exists('override', $data) && $data['override'] !== null) {
            $object->override = $data['override'];
        }
        elseif (\array_key_exists('override', $data)) {
            $object->override = null;
        }
        if (\array_key_exists('overruled', $data) && $data['overruled'] !== null) {
            $object->overruled = $data['overruled'];
        }
        elseif (\array_key_exists('overruled', $data)) {
            $object->overruled = null;
        }
        if (\array_key_exists('source', $data) && $data['source'] !== null) {
            $object->source = $data['source'];
        }
        elseif (\array_key_exists('source', $data)) {
            $object->source = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->effective ?? null)) {
            $dataArray['effective'] = $data->effective;
        }
        if (null !== ($data->locked ?? null)) {
            $dataArray['locked'] = $data->locked;
        }
        if (array_key_exists('override', get_object_vars($data))) {
            if (null !== $data->override) {
                $dataArray['override'] = $data->override;
            } else {
                $dataArray['override'] = null;
            }
        }
        if (null !== ($data->overruled ?? null)) {
            $dataArray['overruled'] = $data->overruled;
        }
        if (null !== ($data->source ?? null)) {
            $dataArray['source'] = $data->source;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldPolicyBoolMember::class => false];
    }
}