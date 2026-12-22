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
class IdentityProviderResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\IdentityProviderResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\IdentityProviderResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\IdentityProviderResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\IdentityProviderResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('hasClientSecret', $data) && \is_int($data['hasClientSecret'])) {
            $data['hasClientSecret'] = (bool) $data['hasClientSecret'];
        }
        if (\array_key_exists('oidcMultiTenant', $data) && \is_int($data['oidcMultiTenant'])) {
            $data['oidcMultiTenant'] = (bool) $data['oidcMultiTenant'];
        }
        if (\array_key_exists('syncRolesFromIdp', $data) && \is_int($data['syncRolesFromIdp'])) {
            $data['syncRolesFromIdp'] = (bool) $data['syncRolesFromIdp'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('allowedEmailDomains', $data) && $data['allowedEmailDomains'] !== null) {
            $values = [];
            foreach ($data['allowedEmailDomains'] as $value) {
                $values[] = $value;
            }
            $object->allowedEmailDomains = $values;
        }
        elseif (\array_key_exists('allowedEmailDomains', $data)) {
            $object->allowedEmailDomains = null;
        }
        if (\array_key_exists('allowedRoleIds', $data) && $data['allowedRoleIds'] !== null) {
            $values_1 = [];
            foreach ($data['allowedRoleIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->allowedRoleIds = $values_1;
        }
        elseif (\array_key_exists('allowedRoleIds', $data)) {
            $object->allowedRoleIds = null;
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $object->code = $data['code'];
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date;
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
        }
        if (\array_key_exists('hasClientSecret', $data) && $data['hasClientSecret'] !== null) {
            $object->hasClientSecret = $data['hasClientSecret'];
        }
        elseif (\array_key_exists('hasClientSecret', $data)) {
            $object->hasClientSecret = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('oidcClientAuthMethod', $data) && $data['oidcClientAuthMethod'] !== null) {
            $object->oidcClientAuthMethod = $data['oidcClientAuthMethod'];
        }
        elseif (\array_key_exists('oidcClientAuthMethod', $data)) {
            $object->oidcClientAuthMethod = null;
        }
        if (\array_key_exists('oidcClientId', $data) && $data['oidcClientId'] !== null) {
            $object->oidcClientId = $data['oidcClientId'];
        }
        elseif (\array_key_exists('oidcClientId', $data)) {
            $object->oidcClientId = null;
        }
        if (\array_key_exists('oidcIssuerPattern', $data) && $data['oidcIssuerPattern'] !== null) {
            $object->oidcIssuerPattern = $data['oidcIssuerPattern'];
        }
        elseif (\array_key_exists('oidcIssuerPattern', $data)) {
            $object->oidcIssuerPattern = null;
        }
        if (\array_key_exists('oidcIssuerUrl', $data) && $data['oidcIssuerUrl'] !== null) {
            $object->oidcIssuerUrl = $data['oidcIssuerUrl'];
        }
        elseif (\array_key_exists('oidcIssuerUrl', $data)) {
            $object->oidcIssuerUrl = null;
        }
        if (\array_key_exists('oidcMultiTenant', $data) && $data['oidcMultiTenant'] !== null) {
            $object->oidcMultiTenant = $data['oidcMultiTenant'];
        }
        elseif (\array_key_exists('oidcMultiTenant', $data)) {
            $object->oidcMultiTenant = null;
        }
        if (\array_key_exists('syncRolesFromIdp', $data) && $data['syncRolesFromIdp'] !== null) {
            $object->syncRolesFromIdp = $data['syncRolesFromIdp'];
        }
        elseif (\array_key_exists('syncRolesFromIdp', $data)) {
            $object->syncRolesFromIdp = null;
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $object->type = $data['type'];
        }
        elseif (\array_key_exists('type', $data)) {
            $object->type = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_1) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_1;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->allowedEmailDomains ?? null)) {
            $values = [];
            foreach ($data->allowedEmailDomains as $value) {
                $values[] = $value;
            }
            $dataArray['allowedEmailDomains'] = $values;
        }
        if (null !== ($data->allowedRoleIds ?? null)) {
            $values_1 = [];
            foreach ($data->allowedRoleIds as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['allowedRoleIds'] = $values_1;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->hasClientSecret ?? null)) {
            $dataArray['hasClientSecret'] = $data->hasClientSecret;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (null !== ($data->oidcClientAuthMethod ?? null)) {
            $dataArray['oidcClientAuthMethod'] = $data->oidcClientAuthMethod;
        }
        if (array_key_exists('oidcClientId', get_object_vars($data)) && null !== ($data->oidcClientId ?? null)) {
            $dataArray['oidcClientId'] = $data->oidcClientId;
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
        if (null !== ($data->syncRolesFromIdp ?? null)) {
            $dataArray['syncRolesFromIdp'] = $data->syncRolesFromIdp;
        }
        if (null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\IdentityProviderResponse::class => false];
    }
}