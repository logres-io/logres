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
class AppBinaryFactsResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AppBinaryFactsResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AppBinaryFactsResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AppBinaryFactsResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AppBinaryFactsResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('debugCertificate', $data) && \is_int($data['debugCertificate'])) {
            $data['debugCertificate'] = (bool) $data['debugCertificate'];
        }
        if (\array_key_exists('debuggable', $data) && \is_int($data['debuggable'])) {
            $data['debuggable'] = (bool) $data['debuggable'];
        }
        if (\array_key_exists('debugCertificate', $data) && $data['debugCertificate'] !== null) {
            $object->debugCertificate = $data['debugCertificate'];
        }
        elseif (\array_key_exists('debugCertificate', $data)) {
            $object->debugCertificate = null;
        }
        if (\array_key_exists('debuggable', $data) && $data['debuggable'] !== null) {
            $object->debuggable = $data['debuggable'];
        }
        elseif (\array_key_exists('debuggable', $data)) {
            $object->debuggable = null;
        }
        if (\array_key_exists('minSdk', $data) && $data['minSdk'] !== null) {
            $object->minSdk = $data['minSdk'];
        }
        elseif (\array_key_exists('minSdk', $data)) {
            $object->minSdk = null;
        }
        if (\array_key_exists('packageName', $data) && $data['packageName'] !== null) {
            $object->packageName = $data['packageName'];
        }
        elseif (\array_key_exists('packageName', $data)) {
            $object->packageName = null;
        }
        if (\array_key_exists('platform', $data) && $data['platform'] !== null) {
            $object->platform = $data['platform'];
        }
        elseif (\array_key_exists('platform', $data)) {
            $object->platform = null;
        }
        if (\array_key_exists('runtimeVersion', $data) && $data['runtimeVersion'] !== null) {
            $object->runtimeVersion = $data['runtimeVersion'];
        }
        elseif (\array_key_exists('runtimeVersion', $data)) {
            $object->runtimeVersion = null;
        }
        if (\array_key_exists('signingCertificateSha256', $data) && $data['signingCertificateSha256'] !== null) {
            $object->signingCertificateSha256 = $data['signingCertificateSha256'];
        }
        elseif (\array_key_exists('signingCertificateSha256', $data)) {
            $object->signingCertificateSha256 = null;
        }
        if (\array_key_exists('signingCertificateSubject', $data) && $data['signingCertificateSubject'] !== null) {
            $object->signingCertificateSubject = $data['signingCertificateSubject'];
        }
        elseif (\array_key_exists('signingCertificateSubject', $data)) {
            $object->signingCertificateSubject = null;
        }
        if (\array_key_exists('signingSchemes', $data) && $data['signingSchemes'] !== null) {
            $values = [];
            foreach ($data['signingSchemes'] as $value) {
                $values[] = $value;
            }
            $object->signingSchemes = $values;
        }
        elseif (\array_key_exists('signingSchemes', $data)) {
            $object->signingSchemes = null;
        }
        if (\array_key_exists('updateChannel', $data) && $data['updateChannel'] !== null) {
            $object->updateChannel = $data['updateChannel'];
        }
        elseif (\array_key_exists('updateChannel', $data)) {
            $object->updateChannel = null;
        }
        if (\array_key_exists('updateKeyId', $data) && $data['updateKeyId'] !== null) {
            $object->updateKeyId = $data['updateKeyId'];
        }
        elseif (\array_key_exists('updateKeyId', $data)) {
            $object->updateKeyId = null;
        }
        if (\array_key_exists('updateUrl', $data) && $data['updateUrl'] !== null) {
            $object->updateUrl = $data['updateUrl'];
        }
        elseif (\array_key_exists('updateUrl', $data)) {
            $object->updateUrl = null;
        }
        if (\array_key_exists('versionCode', $data) && $data['versionCode'] !== null) {
            $object->versionCode = $data['versionCode'];
        }
        elseif (\array_key_exists('versionCode', $data)) {
            $object->versionCode = null;
        }
        if (\array_key_exists('versionName', $data) && $data['versionName'] !== null) {
            $object->versionName = $data['versionName'];
        }
        elseif (\array_key_exists('versionName', $data)) {
            $object->versionName = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->debugCertificate ?? null)) {
            $dataArray['debugCertificate'] = $data->debugCertificate;
        }
        if (null !== ($data->debuggable ?? null)) {
            $dataArray['debuggable'] = $data->debuggable;
        }
        if (null !== ($data->minSdk ?? null)) {
            $dataArray['minSdk'] = $data->minSdk;
        }
        if (null !== ($data->packageName ?? null)) {
            $dataArray['packageName'] = $data->packageName;
        }
        if (null !== ($data->platform ?? null)) {
            $dataArray['platform'] = $data->platform;
        }
        if (array_key_exists('runtimeVersion', get_object_vars($data)) && null !== ($data->runtimeVersion ?? null)) {
            $dataArray['runtimeVersion'] = $data->runtimeVersion;
        }
        if (null !== ($data->signingCertificateSha256 ?? null)) {
            $dataArray['signingCertificateSha256'] = $data->signingCertificateSha256;
        }
        if (null !== ($data->signingCertificateSubject ?? null)) {
            $dataArray['signingCertificateSubject'] = $data->signingCertificateSubject;
        }
        if (null !== ($data->signingSchemes ?? null)) {
            $values = [];
            foreach ($data->signingSchemes as $value) {
                $values[] = $value;
            }
            $dataArray['signingSchemes'] = $values;
        }
        if (array_key_exists('updateChannel', get_object_vars($data)) && null !== ($data->updateChannel ?? null)) {
            $dataArray['updateChannel'] = $data->updateChannel;
        }
        if (array_key_exists('updateKeyId', get_object_vars($data)) && null !== ($data->updateKeyId ?? null)) {
            $dataArray['updateKeyId'] = $data->updateKeyId;
        }
        if (array_key_exists('updateUrl', get_object_vars($data)) && null !== ($data->updateUrl ?? null)) {
            $dataArray['updateUrl'] = $data->updateUrl;
        }
        if (null !== ($data->versionCode ?? null)) {
            $dataArray['versionCode'] = $data->versionCode;
        }
        if (array_key_exists('versionName', get_object_vars($data)) && null !== ($data->versionName ?? null)) {
            $dataArray['versionName'] = $data->versionName;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\AppBinaryFactsResponse::class => false];
    }
}