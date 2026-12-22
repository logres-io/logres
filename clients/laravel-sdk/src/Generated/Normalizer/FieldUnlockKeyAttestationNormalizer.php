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
class FieldUnlockKeyAttestationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldUnlockKeyAttestation::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldUnlockKeyAttestation::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldUnlockKeyAttestation();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldUnlockKeyAttestation::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('authPerUse', $data) && \is_int($data['authPerUse'])) {
            $data['authPerUse'] = (bool) $data['authPerUse'];
        }
        if (\array_key_exists('biometricOnly', $data) && \is_int($data['biometricOnly'])) {
            $data['biometricOnly'] = (bool) $data['biometricOnly'];
        }
        if (\array_key_exists('challengeMatches', $data) && \is_int($data['challengeMatches'])) {
            $data['challengeMatches'] = (bool) $data['challengeMatches'];
        }
        if (\array_key_exists('meetsRequirement', $data) && \is_int($data['meetsRequirement'])) {
            $data['meetsRequirement'] = (bool) $data['meetsRequirement'];
        }
        if (\array_key_exists('signP256', $data) && \is_int($data['signP256'])) {
            $data['signP256'] = (bool) $data['signP256'];
        }
        if (\array_key_exists('attestationSecurityLevel', $data) && $data['attestationSecurityLevel'] !== null) {
            $object->attestationSecurityLevel = $data['attestationSecurityLevel'];
        }
        elseif (\array_key_exists('attestationSecurityLevel', $data)) {
            $object->attestationSecurityLevel = null;
        }
        if (\array_key_exists('attestationVersion', $data) && $data['attestationVersion'] !== null) {
            $object->attestationVersion = $data['attestationVersion'];
        }
        elseif (\array_key_exists('attestationVersion', $data)) {
            $object->attestationVersion = null;
        }
        if (\array_key_exists('authPerUse', $data) && $data['authPerUse'] !== null) {
            $object->authPerUse = $data['authPerUse'];
        }
        elseif (\array_key_exists('authPerUse', $data)) {
            $object->authPerUse = null;
        }
        if (\array_key_exists('biometricOnly', $data) && $data['biometricOnly'] !== null) {
            $object->biometricOnly = $data['biometricOnly'];
        }
        elseif (\array_key_exists('biometricOnly', $data)) {
            $object->biometricOnly = null;
        }
        if (\array_key_exists('challengeMatches', $data) && $data['challengeMatches'] !== null) {
            $object->challengeMatches = $data['challengeMatches'];
        }
        elseif (\array_key_exists('challengeMatches', $data)) {
            $object->challengeMatches = null;
        }
        if (\array_key_exists('checkedAt', $data) && $data['checkedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['checkedAt']);
            if (false === $date) {
                if (is_string($data['checkedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['checkedAt'])) {
                    try {
                        $date = new \DateTime($data['checkedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['checkedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['checkedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->checkedAt = $date;
        }
        elseif (\array_key_exists('checkedAt', $data)) {
            $object->checkedAt = null;
        }
        if (\array_key_exists('dates', $data) && $data['dates'] !== null) {
            $object->dates = $data['dates'];
        }
        elseif (\array_key_exists('dates', $data)) {
            $object->dates = null;
        }
        if (\array_key_exists('datesProblem', $data) && $data['datesProblem'] !== null) {
            $object->datesProblem = $data['datesProblem'];
        }
        elseif (\array_key_exists('datesProblem', $data)) {
            $object->datesProblem = null;
        }
        if (\array_key_exists('format', $data) && $data['format'] !== null) {
            $object->format = $data['format'];
        }
        elseif (\array_key_exists('format', $data)) {
            $object->format = null;
        }
        if (\array_key_exists('meetsRequirement', $data) && $data['meetsRequirement'] !== null) {
            $object->meetsRequirement = $data['meetsRequirement'];
        }
        elseif (\array_key_exists('meetsRequirement', $data)) {
            $object->meetsRequirement = null;
        }
        if (\array_key_exists('problem', $data) && $data['problem'] !== null) {
            $object->problem = $data['problem'];
        }
        elseif (\array_key_exists('problem', $data)) {
            $object->problem = null;
        }
        if (\array_key_exists('provisioning', $data) && $data['provisioning'] !== null) {
            $object->provisioning = $data['provisioning'];
        }
        elseif (\array_key_exists('provisioning', $data)) {
            $object->provisioning = null;
        }
        if (\array_key_exists('revocation', $data) && $data['revocation'] !== null) {
            $object->revocation = $data['revocation'];
        }
        elseif (\array_key_exists('revocation', $data)) {
            $object->revocation = null;
        }
        if (\array_key_exists('rootFingerprint', $data) && $data['rootFingerprint'] !== null) {
            $object->rootFingerprint = $data['rootFingerprint'];
        }
        elseif (\array_key_exists('rootFingerprint', $data)) {
            $object->rootFingerprint = null;
        }
        if (\array_key_exists('securityLevel', $data) && $data['securityLevel'] !== null) {
            $object->securityLevel = $data['securityLevel'];
        }
        elseif (\array_key_exists('securityLevel', $data)) {
            $object->securityLevel = null;
        }
        if (\array_key_exists('signP256', $data) && $data['signP256'] !== null) {
            $object->signP256 = $data['signP256'];
        }
        elseif (\array_key_exists('signP256', $data)) {
            $object->signP256 = null;
        }
        if (\array_key_exists('verdict', $data) && $data['verdict'] !== null) {
            $object->verdict = $data['verdict'];
        }
        elseif (\array_key_exists('verdict', $data)) {
            $object->verdict = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('attestationSecurityLevel', get_object_vars($data)) && null !== ($data->attestationSecurityLevel ?? null)) {
            $dataArray['attestationSecurityLevel'] = $data->attestationSecurityLevel;
        }
        if (array_key_exists('attestationVersion', get_object_vars($data)) && null !== ($data->attestationVersion ?? null)) {
            $dataArray['attestationVersion'] = $data->attestationVersion;
        }
        if (null !== ($data->authPerUse ?? null)) {
            $dataArray['authPerUse'] = $data->authPerUse;
        }
        if (null !== ($data->biometricOnly ?? null)) {
            $dataArray['biometricOnly'] = $data->biometricOnly;
        }
        if (null !== ($data->challengeMatches ?? null)) {
            $dataArray['challengeMatches'] = $data->challengeMatches;
        }
        if (array_key_exists('checkedAt', get_object_vars($data)) && null !== ($data->checkedAt ?? null)) {
            $dataArray['checkedAt'] = $data->checkedAt->format('000000' === $data->checkedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('dates', get_object_vars($data)) && null !== ($data->dates ?? null)) {
            $dataArray['dates'] = $data->dates;
        }
        if (array_key_exists('datesProblem', get_object_vars($data)) && null !== ($data->datesProblem ?? null)) {
            $dataArray['datesProblem'] = $data->datesProblem;
        }
        if (null !== ($data->format ?? null)) {
            $dataArray['format'] = $data->format;
        }
        if (null !== ($data->meetsRequirement ?? null)) {
            $dataArray['meetsRequirement'] = $data->meetsRequirement;
        }
        if (array_key_exists('problem', get_object_vars($data)) && null !== ($data->problem ?? null)) {
            $dataArray['problem'] = $data->problem;
        }
        if (array_key_exists('provisioning', get_object_vars($data)) && null !== ($data->provisioning ?? null)) {
            $dataArray['provisioning'] = $data->provisioning;
        }
        if (array_key_exists('revocation', get_object_vars($data)) && null !== ($data->revocation ?? null)) {
            $dataArray['revocation'] = $data->revocation;
        }
        if (array_key_exists('rootFingerprint', get_object_vars($data)) && null !== ($data->rootFingerprint ?? null)) {
            $dataArray['rootFingerprint'] = $data->rootFingerprint;
        }
        if (array_key_exists('securityLevel', get_object_vars($data)) && null !== ($data->securityLevel ?? null)) {
            $dataArray['securityLevel'] = $data->securityLevel;
        }
        if (null !== ($data->signP256 ?? null)) {
            $dataArray['signP256'] = $data->signP256;
        }
        if (null !== ($data->verdict ?? null)) {
            $dataArray['verdict'] = $data->verdict;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldUnlockKeyAttestation::class => false];
    }
}