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
class FieldPolicyResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldPolicyResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldPolicyResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldPolicyResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldPolicyResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('isDefault', $data) && \is_int($data['isDefault'])) {
            $data['isDefault'] = (bool) $data['isDefault'];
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
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('badgeOnlyLogin', $data) && $data['badgeOnlyLogin'] !== null) {
            $object->badgeOnlyLogin = $data['badgeOnlyLogin'];
        }
        elseif (\array_key_exists('badgeOnlyLogin', $data)) {
            $object->badgeOnlyLogin = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('hardLockThreshold', $data) && $data['hardLockThreshold'] !== null) {
            $object->hardLockThreshold = $data['hardLockThreshold'];
        }
        elseif (\array_key_exists('hardLockThreshold', $data)) {
            $object->hardLockThreshold = null;
        }
        if (\array_key_exists('impersonationMaxSecs', $data) && $data['impersonationMaxSecs'] !== null) {
            $object->impersonationMaxSecs = $data['impersonationMaxSecs'];
        }
        elseif (\array_key_exists('impersonationMaxSecs', $data)) {
            $object->impersonationMaxSecs = null;
        }
        if (\array_key_exists('isDefault', $data) && $data['isDefault'] !== null) {
            $object->isDefault = $data['isDefault'];
        }
        elseif (\array_key_exists('isDefault', $data)) {
            $object->isDefault = null;
        }
        if (\array_key_exists('lockedMembers', $data) && $data['lockedMembers'] !== null) {
            $values = [];
            foreach ($data['lockedMembers'] as $value) {
                $values[] = $value;
            }
            $object->lockedMembers = $values;
        }
        elseif (\array_key_exists('lockedMembers', $data)) {
            $object->lockedMembers = null;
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
        if (\array_key_exists('pinMinLength', $data) && $data['pinMinLength'] !== null) {
            $object->pinMinLength = $data['pinMinLength'];
        }
        elseif (\array_key_exists('pinMinLength', $data)) {
            $object->pinMinLength = null;
        }
        if (\array_key_exists('pinReauthDays', $data) && $data['pinReauthDays'] !== null) {
            $object->pinReauthDays = $data['pinReauthDays'];
        }
        elseif (\array_key_exists('pinReauthDays', $data)) {
            $object->pinReauthDays = null;
        }
        if (\array_key_exists('requireAttestation', $data) && $data['requireAttestation'] !== null) {
            $object->requireAttestation = $data['requireAttestation'];
        }
        elseif (\array_key_exists('requireAttestation', $data)) {
            $object->requireAttestation = null;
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
        if (\array_key_exists('softLockSecs', $data) && $data['softLockSecs'] !== null) {
            $object->softLockSecs = $data['softLockSecs'];
        }
        elseif (\array_key_exists('softLockSecs', $data)) {
            $object->softLockSecs = null;
        }
        if (\array_key_exists('softLockThreshold', $data) && $data['softLockThreshold'] !== null) {
            $object->softLockThreshold = $data['softLockThreshold'];
        }
        elseif (\array_key_exists('softLockThreshold', $data)) {
            $object->softLockThreshold = null;
        }
        if (\array_key_exists('unenrolledIdleSecs', $data) && $data['unenrolledIdleSecs'] !== null) {
            $object->unenrolledIdleSecs = $data['unenrolledIdleSecs'];
        }
        elseif (\array_key_exists('unenrolledIdleSecs', $data)) {
            $object->unenrolledIdleSecs = null;
        }
        if (\array_key_exists('unlockKeyAttestation', $data) && $data['unlockKeyAttestation'] !== null) {
            $object->unlockKeyAttestation = $data['unlockKeyAttestation'];
        }
        elseif (\array_key_exists('unlockKeyAttestation', $data)) {
            $object->unlockKeyAttestation = null;
        }
        if (\array_key_exists('unlockKeysEnabled', $data) && $data['unlockKeysEnabled'] !== null) {
            $object->unlockKeysEnabled = $data['unlockKeysEnabled'];
        }
        elseif (\array_key_exists('unlockKeysEnabled', $data)) {
            $object->unlockKeysEnabled = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        if (\array_key_exists('workerCodeDigits', $data) && $data['workerCodeDigits'] !== null) {
            $object->workerCodeDigits = $data['workerCodeDigits'];
        }
        elseif (\array_key_exists('workerCodeDigits', $data)) {
            $object->workerCodeDigits = null;
        }
        if (\array_key_exists('workerMaySetOwnPhoto', $data) && $data['workerMaySetOwnPhoto'] !== null) {
            $object->workerMaySetOwnPhoto = $data['workerMaySetOwnPhoto'];
        }
        elseif (\array_key_exists('workerMaySetOwnPhoto', $data)) {
            $object->workerMaySetOwnPhoto = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->badgeOnlyLogin ?? null)) {
            $dataArray['badgeOnlyLogin'] = $data->badgeOnlyLogin;
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->hardLockThreshold ?? null)) {
            $dataArray['hardLockThreshold'] = $data->hardLockThreshold;
        }
        if (null !== ($data->impersonationMaxSecs ?? null)) {
            $dataArray['impersonationMaxSecs'] = $data->impersonationMaxSecs;
        }
        if (null !== ($data->isDefault ?? null)) {
            $dataArray['isDefault'] = $data->isDefault;
        }
        if (null !== ($data->lockedMembers ?? null)) {
            $values = [];
            foreach ($data->lockedMembers as $value) {
                $values[] = $value;
            }
            $dataArray['lockedMembers'] = $values;
        }
        if (null !== ($data->personalIdleSecs ?? null)) {
            $dataArray['personalIdleSecs'] = $data->personalIdleSecs;
        }
        if (null !== ($data->photosEnabled ?? null)) {
            $dataArray['photosEnabled'] = $data->photosEnabled;
        }
        if (null !== ($data->pinMinLength ?? null)) {
            $dataArray['pinMinLength'] = $data->pinMinLength;
        }
        if (null !== ($data->pinReauthDays ?? null)) {
            $dataArray['pinReauthDays'] = $data->pinReauthDays;
        }
        if (null !== ($data->requireAttestation ?? null)) {
            $dataArray['requireAttestation'] = $data->requireAttestation;
        }
        if (null !== ($data->requireEnrolledDevice ?? null)) {
            $dataArray['requireEnrolledDevice'] = $data->requireEnrolledDevice;
        }
        if (null !== ($data->sharedIdleSecs ?? null)) {
            $dataArray['sharedIdleSecs'] = $data->sharedIdleSecs;
        }
        if (null !== ($data->shiftMaxSecs ?? null)) {
            $dataArray['shiftMaxSecs'] = $data->shiftMaxSecs;
        }
        if (null !== ($data->softLockSecs ?? null)) {
            $dataArray['softLockSecs'] = $data->softLockSecs;
        }
        if (null !== ($data->softLockThreshold ?? null)) {
            $dataArray['softLockThreshold'] = $data->softLockThreshold;
        }
        if (null !== ($data->unenrolledIdleSecs ?? null)) {
            $dataArray['unenrolledIdleSecs'] = $data->unenrolledIdleSecs;
        }
        if (null !== ($data->unlockKeyAttestation ?? null)) {
            $dataArray['unlockKeyAttestation'] = $data->unlockKeyAttestation;
        }
        if (null !== ($data->unlockKeysEnabled ?? null)) {
            $dataArray['unlockKeysEnabled'] = $data->unlockKeysEnabled;
        }
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->workerCodeDigits ?? null)) {
            $dataArray['workerCodeDigits'] = $data->workerCodeDigits;
        }
        if (null !== ($data->workerMaySetOwnPhoto ?? null)) {
            $dataArray['workerMaySetOwnPhoto'] = $data->workerMaySetOwnPhoto;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldPolicyResponse::class => false];
    }
}