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
class FieldPolicyMembersNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldPolicyMembers::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldPolicyMembers::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldPolicyMembers();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldPolicyMembers::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('badgeOnlyLogin', $data) && $data['badgeOnlyLogin'] !== null) {
            $object->badgeOnlyLogin = $this->denormalizer->denormalize($data['badgeOnlyLogin'], \Logres\Generated\Model\FieldPolicyBoolMember::class, 'json', $context);
        }
        elseif (\array_key_exists('badgeOnlyLogin', $data)) {
            $object->badgeOnlyLogin = null;
        }
        if (\array_key_exists('personalIdleSecs', $data) && $data['personalIdleSecs'] !== null) {
            $object->personalIdleSecs = $this->denormalizer->denormalize($data['personalIdleSecs'], \Logres\Generated\Model\FieldPolicyIntMember::class, 'json', $context);
        }
        elseif (\array_key_exists('personalIdleSecs', $data)) {
            $object->personalIdleSecs = null;
        }
        if (\array_key_exists('photosEnabled', $data) && $data['photosEnabled'] !== null) {
            $object->photosEnabled = $this->denormalizer->denormalize($data['photosEnabled'], \Logres\Generated\Model\FieldPolicyBoolMember::class, 'json', $context);
        }
        elseif (\array_key_exists('photosEnabled', $data)) {
            $object->photosEnabled = null;
        }
        if (\array_key_exists('requireEnrolledDevice', $data) && $data['requireEnrolledDevice'] !== null) {
            $object->requireEnrolledDevice = $this->denormalizer->denormalize($data['requireEnrolledDevice'], \Logres\Generated\Model\FieldPolicyBoolMember::class, 'json', $context);
        }
        elseif (\array_key_exists('requireEnrolledDevice', $data)) {
            $object->requireEnrolledDevice = null;
        }
        if (\array_key_exists('sharedIdleSecs', $data) && $data['sharedIdleSecs'] !== null) {
            $object->sharedIdleSecs = $this->denormalizer->denormalize($data['sharedIdleSecs'], \Logres\Generated\Model\FieldPolicyIntMember::class, 'json', $context);
        }
        elseif (\array_key_exists('sharedIdleSecs', $data)) {
            $object->sharedIdleSecs = null;
        }
        if (\array_key_exists('shiftMaxSecs', $data) && $data['shiftMaxSecs'] !== null) {
            $object->shiftMaxSecs = $this->denormalizer->denormalize($data['shiftMaxSecs'], \Logres\Generated\Model\FieldPolicyIntMember::class, 'json', $context);
        }
        elseif (\array_key_exists('shiftMaxSecs', $data)) {
            $object->shiftMaxSecs = null;
        }
        if (\array_key_exists('unenrolledIdleSecs', $data) && $data['unenrolledIdleSecs'] !== null) {
            $object->unenrolledIdleSecs = $this->denormalizer->denormalize($data['unenrolledIdleSecs'], \Logres\Generated\Model\FieldPolicyIntMember::class, 'json', $context);
        }
        elseif (\array_key_exists('unenrolledIdleSecs', $data)) {
            $object->unenrolledIdleSecs = null;
        }
        if (\array_key_exists('unlockKeysEnabled', $data) && $data['unlockKeysEnabled'] !== null) {
            $object->unlockKeysEnabled = $this->denormalizer->denormalize($data['unlockKeysEnabled'], \Logres\Generated\Model\FieldPolicyBoolMember::class, 'json', $context);
        }
        elseif (\array_key_exists('unlockKeysEnabled', $data)) {
            $object->unlockKeysEnabled = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->badgeOnlyLogin ?? null)) {
            $normalized = $this->normalizer->normalize($data->badgeOnlyLogin, 'json', $context);
            $dataArray['badgeOnlyLogin'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->personalIdleSecs ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->personalIdleSecs, 'json', $context);
            $dataArray['personalIdleSecs'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (null !== ($data->photosEnabled ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->photosEnabled, 'json', $context);
            $dataArray['photosEnabled'] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (null !== ($data->requireEnrolledDevice ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->requireEnrolledDevice, 'json', $context);
            $dataArray['requireEnrolledDevice'] = \is_iterable($normalized_3) ? new \Logres\Generated\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (null !== ($data->sharedIdleSecs ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->sharedIdleSecs, 'json', $context);
            $dataArray['sharedIdleSecs'] = \is_iterable($normalized_4) ? new \Logres\Generated\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (null !== ($data->shiftMaxSecs ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->shiftMaxSecs, 'json', $context);
            $dataArray['shiftMaxSecs'] = \is_iterable($normalized_5) ? new \Logres\Generated\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (null !== ($data->unenrolledIdleSecs ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->unenrolledIdleSecs, 'json', $context);
            $dataArray['unenrolledIdleSecs'] = \is_iterable($normalized_6) ? new \Logres\Generated\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (null !== ($data->unlockKeysEnabled ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->unlockKeysEnabled, 'json', $context);
            $dataArray['unlockKeysEnabled'] = \is_iterable($normalized_7) ? new \Logres\Generated\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldPolicyMembers::class => false];
    }
}