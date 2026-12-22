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
class FieldPolicyOverrideValuesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldPolicyOverrideValues::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldPolicyOverrideValues::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldPolicyOverrideValues();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldPolicyOverrideValues::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('badgeOnlyLogin', $data) && \is_int($data['badgeOnlyLogin'])) {
            $data['badgeOnlyLogin'] = (bool) $data['badgeOnlyLogin'];
        }
        if (\array_key_exists('photosEnabled', $data) && \is_int($data['photosEnabled'])) {
            $data['photosEnabled'] = (bool) $data['photosEnabled'];
        }
        if (\array_key_exists('requireEnrolledDevice', $data) && \is_int($data['requireEnrolledDevice'])) {
            $data['requireEnrolledDevice'] = (bool) $data['requireEnrolledDevice'];
        }
        if (\array_key_exists('unlockKeysEnabled', $data) && \is_int($data['unlockKeysEnabled'])) {
            $data['unlockKeysEnabled'] = (bool) $data['unlockKeysEnabled'];
        }
        if (\array_key_exists('badgeOnlyLogin', $data) && $data['badgeOnlyLogin'] !== null) {
            $object->badgeOnlyLogin = $data['badgeOnlyLogin'];
        }
        elseif (\array_key_exists('badgeOnlyLogin', $data)) {
            $object->badgeOnlyLogin = null;
        }
        if (\array_key_exists('personalIdleSecs', $data) && $data['personalIdleSecs'] !== null) {
            $object->personalIdleSecs = $data['personalIdleSecs'];
        }
        elseif (\array_key_exists('personalIdleSecs', $data)) {
            $object->personalIdleSecs = null;
        }
        if (\array_key_exists('photosEnabled', $data) && $data['photosEnabled'] !== null) {
            $object->photosEnabled = $data['photosEnabled'];
        }
        elseif (\array_key_exists('photosEnabled', $data)) {
            $object->photosEnabled = null;
        }
        if (\array_key_exists('requireEnrolledDevice', $data) && $data['requireEnrolledDevice'] !== null) {
            $object->requireEnrolledDevice = $data['requireEnrolledDevice'];
        }
        elseif (\array_key_exists('requireEnrolledDevice', $data)) {
            $object->requireEnrolledDevice = null;
        }
        if (\array_key_exists('sharedIdleSecs', $data) && $data['sharedIdleSecs'] !== null) {
            $object->sharedIdleSecs = $data['sharedIdleSecs'];
        }
        elseif (\array_key_exists('sharedIdleSecs', $data)) {
            $object->sharedIdleSecs = null;
        }
        if (\array_key_exists('shiftMaxSecs', $data) && $data['shiftMaxSecs'] !== null) {
            $object->shiftMaxSecs = $data['shiftMaxSecs'];
        }
        elseif (\array_key_exists('shiftMaxSecs', $data)) {
            $object->shiftMaxSecs = null;
        }
        if (\array_key_exists('unenrolledIdleSecs', $data) && $data['unenrolledIdleSecs'] !== null) {
            $object->unenrolledIdleSecs = $data['unenrolledIdleSecs'];
        }
        elseif (\array_key_exists('unenrolledIdleSecs', $data)) {
            $object->unenrolledIdleSecs = null;
        }
        if (\array_key_exists('unlockKeysEnabled', $data) && $data['unlockKeysEnabled'] !== null) {
            $object->unlockKeysEnabled = $data['unlockKeysEnabled'];
        }
        elseif (\array_key_exists('unlockKeysEnabled', $data)) {
            $object->unlockKeysEnabled = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('badgeOnlyLogin', get_object_vars($data)) && null !== ($data->badgeOnlyLogin ?? null)) {
            $dataArray['badgeOnlyLogin'] = $data->badgeOnlyLogin;
        }
        if (array_key_exists('personalIdleSecs', get_object_vars($data)) && null !== ($data->personalIdleSecs ?? null)) {
            $dataArray['personalIdleSecs'] = $data->personalIdleSecs;
        }
        if (array_key_exists('photosEnabled', get_object_vars($data)) && null !== ($data->photosEnabled ?? null)) {
            $dataArray['photosEnabled'] = $data->photosEnabled;
        }
        if (array_key_exists('requireEnrolledDevice', get_object_vars($data)) && null !== ($data->requireEnrolledDevice ?? null)) {
            $dataArray['requireEnrolledDevice'] = $data->requireEnrolledDevice;
        }
        if (array_key_exists('sharedIdleSecs', get_object_vars($data)) && null !== ($data->sharedIdleSecs ?? null)) {
            $dataArray['sharedIdleSecs'] = $data->sharedIdleSecs;
        }
        if (array_key_exists('shiftMaxSecs', get_object_vars($data)) && null !== ($data->shiftMaxSecs ?? null)) {
            $dataArray['shiftMaxSecs'] = $data->shiftMaxSecs;
        }
        if (array_key_exists('unenrolledIdleSecs', get_object_vars($data)) && null !== ($data->unenrolledIdleSecs ?? null)) {
            $dataArray['unenrolledIdleSecs'] = $data->unenrolledIdleSecs;
        }
        if (array_key_exists('unlockKeysEnabled', get_object_vars($data)) && null !== ($data->unlockKeysEnabled ?? null)) {
            $dataArray['unlockKeysEnabled'] = $data->unlockKeysEnabled;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldPolicyOverrideValues::class => false];
    }
}