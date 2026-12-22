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
class SignatureVerificationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SignatureVerification::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SignatureVerification::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SignatureVerification();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SignatureVerification::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('allowLegacySha1', $data) && \is_int($data['allowLegacySha1'])) {
            $data['allowLegacySha1'] = (bool) $data['allowLegacySha1'];
        }
        if (\array_key_exists('attached', $data) && \is_int($data['attached'])) {
            $data['attached'] = (bool) $data['attached'];
        }
        if (\array_key_exists('trustAsCa', $data) && \is_int($data['trustAsCa'])) {
            $data['trustAsCa'] = (bool) $data['trustAsCa'];
        }
        if (\array_key_exists('allowLegacySha1', $data) && $data['allowLegacySha1'] !== null) {
            $object->allowLegacySha1 = $data['allowLegacySha1'];
        }
        elseif (\array_key_exists('allowLegacySha1', $data)) {
            $object->allowLegacySha1 = null;
        }
        if (\array_key_exists('attached', $data) && $data['attached'] !== null) {
            $object->attached = $data['attached'];
        }
        elseif (\array_key_exists('attached', $data)) {
            $object->attached = null;
        }
        if (\array_key_exists('detachedSuffix', $data) && $data['detachedSuffix'] !== null) {
            $object->detachedSuffix = $data['detachedSuffix'];
        }
        elseif (\array_key_exists('detachedSuffix', $data)) {
            $object->detachedSuffix = null;
        }
        if (\array_key_exists('expectedIssuer', $data) && $data['expectedIssuer'] !== null) {
            $object->expectedIssuer = $data['expectedIssuer'];
        }
        elseif (\array_key_exists('expectedIssuer', $data)) {
            $object->expectedIssuer = null;
        }
        if (\array_key_exists('expectedPurpose', $data) && $data['expectedPurpose'] !== null) {
            $object->expectedPurpose = $data['expectedPurpose'];
        }
        elseif (\array_key_exists('expectedPurpose', $data)) {
            $object->expectedPurpose = null;
        }
        if (\array_key_exists('format', $data) && $data['format'] !== null) {
            $object->format = $data['format'];
        }
        elseif (\array_key_exists('format', $data)) {
            $object->format = null;
        }
        if (\array_key_exists('jwksUrl', $data) && $data['jwksUrl'] !== null) {
            $object->jwksUrl = $data['jwksUrl'];
        }
        elseif (\array_key_exists('jwksUrl', $data)) {
            $object->jwksUrl = null;
        }
        if (\array_key_exists('pinFingerprint', $data) && $data['pinFingerprint'] !== null) {
            $object->pinFingerprint = $data['pinFingerprint'];
        }
        elseif (\array_key_exists('pinFingerprint', $data)) {
            $object->pinFingerprint = null;
        }
        if (\array_key_exists('policy', $data) && $data['policy'] !== null) {
            $object->policy = $data['policy'];
        }
        elseif (\array_key_exists('policy', $data)) {
            $object->policy = null;
        }
        if (\array_key_exists('trustAsCa', $data) && $data['trustAsCa'] !== null) {
            $object->trustAsCa = $data['trustAsCa'];
        }
        elseif (\array_key_exists('trustAsCa', $data)) {
            $object->trustAsCa = null;
        }
        if (\array_key_exists('trustSecret', $data) && $data['trustSecret'] !== null) {
            $object->trustSecret = $this->denormalizer->denormalize($data['trustSecret'], \Logres\Generated\Model\SecretRef::class, 'json', $context);
        }
        elseif (\array_key_exists('trustSecret', $data)) {
            $object->trustSecret = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('allowLegacySha1', get_object_vars($data)) && null !== ($data->allowLegacySha1 ?? null)) {
            $dataArray['allowLegacySha1'] = $data->allowLegacySha1;
        }
        if (array_key_exists('attached', get_object_vars($data)) && null !== ($data->attached ?? null)) {
            $dataArray['attached'] = $data->attached;
        }
        if (array_key_exists('detachedSuffix', get_object_vars($data)) && null !== ($data->detachedSuffix ?? null)) {
            $dataArray['detachedSuffix'] = $data->detachedSuffix;
        }
        if (array_key_exists('expectedIssuer', get_object_vars($data)) && null !== ($data->expectedIssuer ?? null)) {
            $dataArray['expectedIssuer'] = $data->expectedIssuer;
        }
        if (array_key_exists('expectedPurpose', get_object_vars($data)) && null !== ($data->expectedPurpose ?? null)) {
            $dataArray['expectedPurpose'] = $data->expectedPurpose;
        }
        if (null !== ($data->format ?? null)) {
            $dataArray['format'] = $data->format;
        }
        if (array_key_exists('jwksUrl', get_object_vars($data)) && null !== ($data->jwksUrl ?? null)) {
            $dataArray['jwksUrl'] = $data->jwksUrl;
        }
        if (array_key_exists('pinFingerprint', get_object_vars($data)) && null !== ($data->pinFingerprint ?? null)) {
            $dataArray['pinFingerprint'] = $data->pinFingerprint;
        }
        if (array_key_exists('policy', get_object_vars($data)) && null !== ($data->policy ?? null)) {
            $dataArray['policy'] = $data->policy;
        }
        if (array_key_exists('trustAsCa', get_object_vars($data)) && null !== ($data->trustAsCa ?? null)) {
            $dataArray['trustAsCa'] = $data->trustAsCa;
        }
        if (array_key_exists('trustSecret', get_object_vars($data)) && null !== ($data->trustSecret ?? null)) {
            $normalized = $this->normalizer->normalize($data->trustSecret, 'json', $context);
            $dataArray['trustSecret'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SignatureVerification::class => false];
    }
}