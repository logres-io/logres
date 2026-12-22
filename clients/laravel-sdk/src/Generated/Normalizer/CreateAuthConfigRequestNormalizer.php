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
class CreateAuthConfigRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateAuthConfigRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateAuthConfigRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateAuthConfigRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateAuthConfigRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('oidcMultiTenant', $data) && \is_int($data['oidcMultiTenant'])) {
            $data['oidcMultiTenant'] = (bool) $data['oidcMultiTenant'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('additionalClientIds', $data) && $data['additionalClientIds'] !== null) {
            $values = [];
            foreach ($data['additionalClientIds'] as $value) {
                $values[] = $value;
            }
            $object->additionalClientIds = $values;
            unset($data['additionalClientIds']);
        }
        elseif (\array_key_exists('additionalClientIds', $data)) {
            $object->additionalClientIds = null;
            unset($data['additionalClientIds']);
        }
        if (\array_key_exists('authProvider', $data) && $data['authProvider'] !== null) {
            $object->authProvider = $data['authProvider'];
            unset($data['authProvider']);
        }
        elseif (\array_key_exists('authProvider', $data)) {
            $object->authProvider = null;
            unset($data['authProvider']);
        }
        if (\array_key_exists('configType', $data) && $data['configType'] !== null) {
            $object->configType = $data['configType'];
            unset($data['configType']);
        }
        elseif (\array_key_exists('configType', $data)) {
            $object->configType = null;
            unset($data['configType']);
        }
        if (\array_key_exists('emailDomain', $data) && $data['emailDomain'] !== null) {
            $object->emailDomain = $data['emailDomain'];
            unset($data['emailDomain']);
        }
        elseif (\array_key_exists('emailDomain', $data)) {
            $object->emailDomain = null;
            unset($data['emailDomain']);
        }
        if (\array_key_exists('grantedClientIds', $data) && $data['grantedClientIds'] !== null) {
            $values_1 = [];
            foreach ($data['grantedClientIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->grantedClientIds = $values_1;
            unset($data['grantedClientIds']);
        }
        elseif (\array_key_exists('grantedClientIds', $data)) {
            $object->grantedClientIds = null;
            unset($data['grantedClientIds']);
        }
        if (\array_key_exists('oidcClientId', $data) && $data['oidcClientId'] !== null) {
            $object->oidcClientId = $data['oidcClientId'];
            unset($data['oidcClientId']);
        }
        elseif (\array_key_exists('oidcClientId', $data)) {
            $object->oidcClientId = null;
            unset($data['oidcClientId']);
        }
        if (\array_key_exists('oidcClientSecretRef', $data) && $data['oidcClientSecretRef'] !== null) {
            $object->oidcClientSecretRef = $data['oidcClientSecretRef'];
            unset($data['oidcClientSecretRef']);
        }
        elseif (\array_key_exists('oidcClientSecretRef', $data)) {
            $object->oidcClientSecretRef = null;
            unset($data['oidcClientSecretRef']);
        }
        if (\array_key_exists('oidcIssuerPattern', $data) && $data['oidcIssuerPattern'] !== null) {
            $object->oidcIssuerPattern = $data['oidcIssuerPattern'];
            unset($data['oidcIssuerPattern']);
        }
        elseif (\array_key_exists('oidcIssuerPattern', $data)) {
            $object->oidcIssuerPattern = null;
            unset($data['oidcIssuerPattern']);
        }
        if (\array_key_exists('oidcIssuerUrl', $data) && $data['oidcIssuerUrl'] !== null) {
            $object->oidcIssuerUrl = $data['oidcIssuerUrl'];
            unset($data['oidcIssuerUrl']);
        }
        elseif (\array_key_exists('oidcIssuerUrl', $data)) {
            $object->oidcIssuerUrl = null;
            unset($data['oidcIssuerUrl']);
        }
        if (\array_key_exists('oidcMultiTenant', $data) && $data['oidcMultiTenant'] !== null) {
            $object->oidcMultiTenant = $data['oidcMultiTenant'];
            unset($data['oidcMultiTenant']);
        }
        elseif (\array_key_exists('oidcMultiTenant', $data)) {
            $object->oidcMultiTenant = null;
            unset($data['oidcMultiTenant']);
        }
        if (\array_key_exists('primaryClientId', $data) && $data['primaryClientId'] !== null) {
            $object->primaryClientId = $data['primaryClientId'];
            unset($data['primaryClientId']);
        }
        elseif (\array_key_exists('primaryClientId', $data)) {
            $object->primaryClientId = null;
            unset($data['primaryClientId']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('additionalClientIds', get_object_vars($data)) && null !== ($data->additionalClientIds ?? null)) {
            $values = [];
            foreach ($data->additionalClientIds as $value) {
                $values[] = $value;
            }
            $dataArray['additionalClientIds'] = $values;
        }
        if (null !== ($data->authProvider ?? null)) {
            $dataArray['authProvider'] = $data->authProvider;
        }
        if (null !== ($data->configType ?? null)) {
            $dataArray['configType'] = $data->configType;
        }
        if (null !== ($data->emailDomain ?? null)) {
            $dataArray['emailDomain'] = $data->emailDomain;
        }
        if (array_key_exists('grantedClientIds', get_object_vars($data)) && null !== ($data->grantedClientIds ?? null)) {
            $values_1 = [];
            foreach ($data->grantedClientIds as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['grantedClientIds'] = $values_1;
        }
        if (array_key_exists('oidcClientId', get_object_vars($data)) && null !== ($data->oidcClientId ?? null)) {
            $dataArray['oidcClientId'] = $data->oidcClientId;
        }
        if (array_key_exists('oidcClientSecretRef', get_object_vars($data)) && null !== ($data->oidcClientSecretRef ?? null)) {
            $dataArray['oidcClientSecretRef'] = $data->oidcClientSecretRef;
        }
        if (array_key_exists('oidcIssuerPattern', get_object_vars($data)) && null !== ($data->oidcIssuerPattern ?? null)) {
            $dataArray['oidcIssuerPattern'] = $data->oidcIssuerPattern;
        }
        if (array_key_exists('oidcIssuerUrl', get_object_vars($data)) && null !== ($data->oidcIssuerUrl ?? null)) {
            $dataArray['oidcIssuerUrl'] = $data->oidcIssuerUrl;
        }
        if (null !== ($data->oidcMultiTenant ?? null)) {
            $dataArray['oidcMultiTenant'] = $data->oidcMultiTenant;
        }
        if (array_key_exists('primaryClientId', get_object_vars($data)) && null !== ($data->primaryClientId ?? null)) {
            $dataArray['primaryClientId'] = $data->primaryClientId;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CreateAuthConfigRequest::class => false];
    }
}