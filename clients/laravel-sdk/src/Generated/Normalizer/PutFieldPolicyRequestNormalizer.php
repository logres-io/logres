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
class PutFieldPolicyRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PutFieldPolicyRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PutFieldPolicyRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PutFieldPolicyRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PutFieldPolicyRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('requireAttestation', $data) && \is_int($data['requireAttestation'])) {
            $data['requireAttestation'] = (bool) $data['requireAttestation'];
        }
        if (\array_key_exists('requireEnrolledDevice', $data) && \is_int($data['requireEnrolledDevice'])) {
            $data['requireEnrolledDevice'] = (bool) $data['requireEnrolledDevice'];
        }
        if (\array_key_exists('unlockKeysEnabled', $data) && \is_int($data['unlockKeysEnabled'])) {
            $data['unlockKeysEnabled'] = (bool) $data['unlockKeysEnabled'];
        }
        if (\array_key_exists('workerMaySetOwnPhoto', $data) && \is_int($data['workerMaySetOwnPhoto'])) {
            $data['workerMaySetOwnPhoto'] = (bool) $data['workerMaySetOwnPhoto'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('badgeOnlyLogin', $data) && $data['badgeOnlyLogin'] !== null) {
            $object->badgeOnlyLogin = $data['badgeOnlyLogin'];
            unset($data['badgeOnlyLogin']);
        }
        elseif (\array_key_exists('badgeOnlyLogin', $data)) {
            $object->badgeOnlyLogin = null;
            unset($data['badgeOnlyLogin']);
        }
        if (\array_key_exists('hardLockThreshold', $data) && $data['hardLockThreshold'] !== null) {
            $object->hardLockThreshold = $data['hardLockThreshold'];
            unset($data['hardLockThreshold']);
        }
        elseif (\array_key_exists('hardLockThreshold', $data)) {
            $object->hardLockThreshold = null;
            unset($data['hardLockThreshold']);
        }
        if (\array_key_exists('impersonationMaxSecs', $data) && $data['impersonationMaxSecs'] !== null) {
            $object->impersonationMaxSecs = $data['impersonationMaxSecs'];
            unset($data['impersonationMaxSecs']);
        }
        elseif (\array_key_exists('impersonationMaxSecs', $data)) {
            $object->impersonationMaxSecs = null;
            unset($data['impersonationMaxSecs']);
        }
        if (\array_key_exists('personalIdleSecs', $data) && $data['personalIdleSecs'] !== null) {
            $object->personalIdleSecs = $data['personalIdleSecs'];
            unset($data['personalIdleSecs']);
        }
        elseif (\array_key_exists('personalIdleSecs', $data)) {
            $object->personalIdleSecs = null;
            unset($data['personalIdleSecs']);
        }
        if (\array_key_exists('photosEnabled', $data) && $data['photosEnabled'] !== null) {
            $object->photosEnabled = $data['photosEnabled'];
            unset($data['photosEnabled']);
        }
        elseif (\array_key_exists('photosEnabled', $data)) {
            $object->photosEnabled = null;
            unset($data['photosEnabled']);
        }
        if (\array_key_exists('pinMinLength', $data) && $data['pinMinLength'] !== null) {
            $object->pinMinLength = $data['pinMinLength'];
            unset($data['pinMinLength']);
        }
        elseif (\array_key_exists('pinMinLength', $data)) {
            $object->pinMinLength = null;
            unset($data['pinMinLength']);
        }
        if (\array_key_exists('pinReauthDays', $data) && $data['pinReauthDays'] !== null) {
            $object->pinReauthDays = $data['pinReauthDays'];
            unset($data['pinReauthDays']);
        }
        elseif (\array_key_exists('pinReauthDays', $data)) {
            $object->pinReauthDays = null;
            unset($data['pinReauthDays']);
        }
        if (\array_key_exists('requireAttestation', $data) && $data['requireAttestation'] !== null) {
            $object->requireAttestation = $data['requireAttestation'];
            unset($data['requireAttestation']);
        }
        elseif (\array_key_exists('requireAttestation', $data)) {
            $object->requireAttestation = null;
            unset($data['requireAttestation']);
        }
        if (\array_key_exists('requireEnrolledDevice', $data) && $data['requireEnrolledDevice'] !== null) {
            $object->requireEnrolledDevice = $data['requireEnrolledDevice'];
            unset($data['requireEnrolledDevice']);
        }
        elseif (\array_key_exists('requireEnrolledDevice', $data)) {
            $object->requireEnrolledDevice = null;
            unset($data['requireEnrolledDevice']);
        }
        if (\array_key_exists('sharedIdleSecs', $data) && $data['sharedIdleSecs'] !== null) {
            $object->sharedIdleSecs = $data['sharedIdleSecs'];
            unset($data['sharedIdleSecs']);
        }
        elseif (\array_key_exists('sharedIdleSecs', $data)) {
            $object->sharedIdleSecs = null;
            unset($data['sharedIdleSecs']);
        }
        if (\array_key_exists('shiftMaxSecs', $data) && $data['shiftMaxSecs'] !== null) {
            $object->shiftMaxSecs = $data['shiftMaxSecs'];
            unset($data['shiftMaxSecs']);
        }
        elseif (\array_key_exists('shiftMaxSecs', $data)) {
            $object->shiftMaxSecs = null;
            unset($data['shiftMaxSecs']);
        }
        if (\array_key_exists('softLockSecs', $data) && $data['softLockSecs'] !== null) {
            $object->softLockSecs = $data['softLockSecs'];
            unset($data['softLockSecs']);
        }
        elseif (\array_key_exists('softLockSecs', $data)) {
            $object->softLockSecs = null;
            unset($data['softLockSecs']);
        }
        if (\array_key_exists('softLockThreshold', $data) && $data['softLockThreshold'] !== null) {
            $object->softLockThreshold = $data['softLockThreshold'];
            unset($data['softLockThreshold']);
        }
        elseif (\array_key_exists('softLockThreshold', $data)) {
            $object->softLockThreshold = null;
            unset($data['softLockThreshold']);
        }
        if (\array_key_exists('unenrolledIdleSecs', $data) && $data['unenrolledIdleSecs'] !== null) {
            $object->unenrolledIdleSecs = $data['unenrolledIdleSecs'];
            unset($data['unenrolledIdleSecs']);
        }
        elseif (\array_key_exists('unenrolledIdleSecs', $data)) {
            $object->unenrolledIdleSecs = null;
            unset($data['unenrolledIdleSecs']);
        }
        if (\array_key_exists('unlockKeyAttestation', $data) && $data['unlockKeyAttestation'] !== null) {
            $object->unlockKeyAttestation = $data['unlockKeyAttestation'];
            unset($data['unlockKeyAttestation']);
        }
        elseif (\array_key_exists('unlockKeyAttestation', $data)) {
            $object->unlockKeyAttestation = null;
            unset($data['unlockKeyAttestation']);
        }
        if (\array_key_exists('unlockKeysEnabled', $data) && $data['unlockKeysEnabled'] !== null) {
            $object->unlockKeysEnabled = $data['unlockKeysEnabled'];
            unset($data['unlockKeysEnabled']);
        }
        elseif (\array_key_exists('unlockKeysEnabled', $data)) {
            $object->unlockKeysEnabled = null;
            unset($data['unlockKeysEnabled']);
        }
        if (\array_key_exists('workerCodeDigits', $data) && $data['workerCodeDigits'] !== null) {
            $object->workerCodeDigits = $data['workerCodeDigits'];
            unset($data['workerCodeDigits']);
        }
        elseif (\array_key_exists('workerCodeDigits', $data)) {
            $object->workerCodeDigits = null;
            unset($data['workerCodeDigits']);
        }
        if (\array_key_exists('workerMaySetOwnPhoto', $data) && $data['workerMaySetOwnPhoto'] !== null) {
            $object->workerMaySetOwnPhoto = $data['workerMaySetOwnPhoto'];
            unset($data['workerMaySetOwnPhoto']);
        }
        elseif (\array_key_exists('workerMaySetOwnPhoto', $data)) {
            $object->workerMaySetOwnPhoto = null;
            unset($data['workerMaySetOwnPhoto']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('badgeOnlyLogin', get_object_vars($data)) && null !== ($data->badgeOnlyLogin ?? null)) {
            $dataArray['badgeOnlyLogin'] = $data->badgeOnlyLogin;
        }
        if (array_key_exists('hardLockThreshold', get_object_vars($data)) && null !== ($data->hardLockThreshold ?? null)) {
            $dataArray['hardLockThreshold'] = $data->hardLockThreshold;
        }
        if (array_key_exists('impersonationMaxSecs', get_object_vars($data)) && null !== ($data->impersonationMaxSecs ?? null)) {
            $dataArray['impersonationMaxSecs'] = $data->impersonationMaxSecs;
        }
        if (array_key_exists('personalIdleSecs', get_object_vars($data)) && null !== ($data->personalIdleSecs ?? null)) {
            $dataArray['personalIdleSecs'] = $data->personalIdleSecs;
        }
        if (array_key_exists('photosEnabled', get_object_vars($data)) && null !== ($data->photosEnabled ?? null)) {
            $dataArray['photosEnabled'] = $data->photosEnabled;
        }
        if (array_key_exists('pinMinLength', get_object_vars($data)) && null !== ($data->pinMinLength ?? null)) {
            $dataArray['pinMinLength'] = $data->pinMinLength;
        }
        if (array_key_exists('pinReauthDays', get_object_vars($data)) && null !== ($data->pinReauthDays ?? null)) {
            $dataArray['pinReauthDays'] = $data->pinReauthDays;
        }
        if (null !== ($data->requireAttestation ?? null)) {
            $dataArray['requireAttestation'] = $data->requireAttestation;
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
        if (array_key_exists('softLockSecs', get_object_vars($data)) && null !== ($data->softLockSecs ?? null)) {
            $dataArray['softLockSecs'] = $data->softLockSecs;
        }
        if (array_key_exists('softLockThreshold', get_object_vars($data)) && null !== ($data->softLockThreshold ?? null)) {
            $dataArray['softLockThreshold'] = $data->softLockThreshold;
        }
        if (array_key_exists('unenrolledIdleSecs', get_object_vars($data)) && null !== ($data->unenrolledIdleSecs ?? null)) {
            $dataArray['unenrolledIdleSecs'] = $data->unenrolledIdleSecs;
        }
        if (array_key_exists('unlockKeyAttestation', get_object_vars($data)) && null !== ($data->unlockKeyAttestation ?? null)) {
            $dataArray['unlockKeyAttestation'] = $data->unlockKeyAttestation;
        }
        if (array_key_exists('unlockKeysEnabled', get_object_vars($data)) && null !== ($data->unlockKeysEnabled ?? null)) {
            $dataArray['unlockKeysEnabled'] = $data->unlockKeysEnabled;
        }
        if (array_key_exists('workerCodeDigits', get_object_vars($data)) && null !== ($data->workerCodeDigits ?? null)) {
            $dataArray['workerCodeDigits'] = $data->workerCodeDigits;
        }
        if (array_key_exists('workerMaySetOwnPhoto', get_object_vars($data)) && null !== ($data->workerMaySetOwnPhoto ?? null)) {
            $dataArray['workerMaySetOwnPhoto'] = $data->workerMaySetOwnPhoto;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\PutFieldPolicyRequest::class => false];
    }
}