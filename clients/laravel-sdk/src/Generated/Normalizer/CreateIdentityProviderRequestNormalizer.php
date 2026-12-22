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
class CreateIdentityProviderRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateIdentityProviderRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateIdentityProviderRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateIdentityProviderRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateIdentityProviderRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('syncRolesFromIdp', $data) && \is_int($data['syncRolesFromIdp'])) {
            $data['syncRolesFromIdp'] = (bool) $data['syncRolesFromIdp'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('allowedEmailDomains', $data) && $data['allowedEmailDomains'] !== null) {
            $values = [];
            foreach ($data['allowedEmailDomains'] as $value) {
                $values[] = $value;
            }
            $object->allowedEmailDomains = $values;
            unset($data['allowedEmailDomains']);
        }
        elseif (\array_key_exists('allowedEmailDomains', $data)) {
            $object->allowedEmailDomains = null;
            unset($data['allowedEmailDomains']);
        }
        if (\array_key_exists('allowedRoleIds', $data) && $data['allowedRoleIds'] !== null) {
            $values_1 = [];
            foreach ($data['allowedRoleIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->allowedRoleIds = $values_1;
            unset($data['allowedRoleIds']);
        }
        elseif (\array_key_exists('allowedRoleIds', $data)) {
            $object->allowedRoleIds = null;
            unset($data['allowedRoleIds']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
        }
        if (\array_key_exists('mappingScope', $data) && $data['mappingScope'] !== null) {
            $object->mappingScope = $data['mappingScope'];
            unset($data['mappingScope']);
        }
        elseif (\array_key_exists('mappingScope', $data)) {
            $object->mappingScope = null;
            unset($data['mappingScope']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('oidcClientAuthMethod', $data) && $data['oidcClientAuthMethod'] !== null) {
            $object->oidcClientAuthMethod = $data['oidcClientAuthMethod'];
            unset($data['oidcClientAuthMethod']);
        }
        elseif (\array_key_exists('oidcClientAuthMethod', $data)) {
            $object->oidcClientAuthMethod = null;
            unset($data['oidcClientAuthMethod']);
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
        if (\array_key_exists('syncRolesFromIdp', $data) && $data['syncRolesFromIdp'] !== null) {
            $object->syncRolesFromIdp = $data['syncRolesFromIdp'];
            unset($data['syncRolesFromIdp']);
        }
        elseif (\array_key_exists('syncRolesFromIdp', $data)) {
            $object->syncRolesFromIdp = null;
            unset($data['syncRolesFromIdp']);
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $object->type = $data['type'];
            unset($data['type']);
        }
        elseif (\array_key_exists('type', $data)) {
            $object->type = null;
            unset($data['type']);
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
        if (array_key_exists('allowedEmailDomains', get_object_vars($data)) && null !== ($data->allowedEmailDomains ?? null)) {
            $values = [];
            foreach ($data->allowedEmailDomains as $value) {
                $values[] = $value;
            }
            $dataArray['allowedEmailDomains'] = $values;
        }
        if (array_key_exists('allowedRoleIds', get_object_vars($data)) && null !== ($data->allowedRoleIds ?? null)) {
            $values_1 = [];
            foreach ($data->allowedRoleIds as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['allowedRoleIds'] = $values_1;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (array_key_exists('mappingScope', get_object_vars($data)) && null !== ($data->mappingScope ?? null)) {
            $dataArray['mappingScope'] = $data->mappingScope;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('oidcClientAuthMethod', get_object_vars($data)) && null !== ($data->oidcClientAuthMethod ?? null)) {
            $dataArray['oidcClientAuthMethod'] = $data->oidcClientAuthMethod;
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
        if (array_key_exists('oidcMultiTenant', get_object_vars($data)) && null !== ($data->oidcMultiTenant ?? null)) {
            $dataArray['oidcMultiTenant'] = $data->oidcMultiTenant;
        }
        if (array_key_exists('primaryClientId', get_object_vars($data)) && null !== ($data->primaryClientId ?? null)) {
            $dataArray['primaryClientId'] = $data->primaryClientId;
        }
        if (array_key_exists('syncRolesFromIdp', get_object_vars($data)) && null !== ($data->syncRolesFromIdp ?? null)) {
            $dataArray['syncRolesFromIdp'] = $data->syncRolesFromIdp;
        }
        if (null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type;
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
        return [\Logres\Generated\Model\CreateIdentityProviderRequest::class => false];
    }
}