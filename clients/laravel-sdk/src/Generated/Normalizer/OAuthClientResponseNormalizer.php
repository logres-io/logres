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
class OAuthClientResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\OAuthClientResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\OAuthClientResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\OAuthClientResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\OAuthClientResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('active', $data) && \is_int($data['active'])) {
            $data['active'] = (bool) $data['active'];
        }
        if (\array_key_exists('apiAccess', $data) && \is_int($data['apiAccess'])) {
            $data['apiAccess'] = (bool) $data['apiAccess'];
        }
        if (\array_key_exists('pkceRequired', $data) && \is_int($data['pkceRequired'])) {
            $data['pkceRequired'] = (bool) $data['pkceRequired'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('accessTokenSignedResponseAlg', $data) && $data['accessTokenSignedResponseAlg'] !== null) {
            $object->accessTokenSignedResponseAlg = $data['accessTokenSignedResponseAlg'];
        }
        elseif (\array_key_exists('accessTokenSignedResponseAlg', $data)) {
            $object->accessTokenSignedResponseAlg = null;
        }
        if (\array_key_exists('active', $data) && $data['active'] !== null) {
            $object->active = $data['active'];
        }
        elseif (\array_key_exists('active', $data)) {
            $object->active = null;
        }
        if (\array_key_exists('allowedOrigins', $data) && $data['allowedOrigins'] !== null) {
            $values = [];
            foreach ($data['allowedOrigins'] as $value) {
                $values[] = $value;
            }
            $object->allowedOrigins = $values;
        }
        elseif (\array_key_exists('allowedOrigins', $data)) {
            $object->allowedOrigins = null;
        }
        if (\array_key_exists('apiAccess', $data) && $data['apiAccess'] !== null) {
            $object->apiAccess = $data['apiAccess'];
        }
        elseif (\array_key_exists('apiAccess', $data)) {
            $object->apiAccess = null;
        }
        if (\array_key_exists('applicationIds', $data) && $data['applicationIds'] !== null) {
            $values_1 = [];
            foreach ($data['applicationIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->applicationIds = $values_1;
        }
        elseif (\array_key_exists('applicationIds', $data)) {
            $object->applicationIds = null;
        }
        if (\array_key_exists('applications', $data) && $data['applications'] !== null) {
            $values_2 = [];
            foreach ($data['applications'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Logres\Generated\Model\OAuthClientApplicationRef::class, 'json', $context);
            }
            $object->applications = $values_2;
        }
        elseif (\array_key_exists('applications', $data)) {
            $object->applications = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('clientName', $data) && $data['clientName'] !== null) {
            $object->clientName = $data['clientName'];
        }
        elseif (\array_key_exists('clientName', $data)) {
            $object->clientName = null;
        }
        if (\array_key_exists('clientType', $data) && $data['clientType'] !== null) {
            $object->clientType = $data['clientType'];
        }
        elseif (\array_key_exists('clientType', $data)) {
            $object->clientType = null;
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
        if (\array_key_exists('defaultScopes', $data) && $data['defaultScopes'] !== null) {
            $values_3 = [];
            foreach ($data['defaultScopes'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->defaultScopes = $values_3;
        }
        elseif (\array_key_exists('defaultScopes', $data)) {
            $object->defaultScopes = null;
        }
        if (\array_key_exists('grantTypes', $data) && $data['grantTypes'] !== null) {
            $values_4 = [];
            foreach ($data['grantTypes'] as $value_4) {
                $values_4[] = $value_4;
            }
            $object->grantTypes = $values_4;
        }
        elseif (\array_key_exists('grantTypes', $data)) {
            $object->grantTypes = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('idTokenSignedResponseAlg', $data) && $data['idTokenSignedResponseAlg'] !== null) {
            $object->idTokenSignedResponseAlg = $data['idTokenSignedResponseAlg'];
        }
        elseif (\array_key_exists('idTokenSignedResponseAlg', $data)) {
            $object->idTokenSignedResponseAlg = null;
        }
        if (\array_key_exists('pkceRequired', $data) && $data['pkceRequired'] !== null) {
            $object->pkceRequired = $data['pkceRequired'];
        }
        elseif (\array_key_exists('pkceRequired', $data)) {
            $object->pkceRequired = null;
        }
        if (\array_key_exists('portalAppId', $data) && $data['portalAppId'] !== null) {
            $object->portalAppId = $data['portalAppId'];
        }
        elseif (\array_key_exists('portalAppId', $data)) {
            $object->portalAppId = null;
        }
        if (\array_key_exists('portalClientId', $data) && $data['portalClientId'] !== null) {
            $object->portalClientId = $data['portalClientId'];
        }
        elseif (\array_key_exists('portalClientId', $data)) {
            $object->portalClientId = null;
        }
        if (\array_key_exists('postLogoutRedirectUris', $data) && $data['postLogoutRedirectUris'] !== null) {
            $values_5 = [];
            foreach ($data['postLogoutRedirectUris'] as $value_5) {
                $values_5[] = $value_5;
            }
            $object->postLogoutRedirectUris = $values_5;
        }
        elseif (\array_key_exists('postLogoutRedirectUris', $data)) {
            $object->postLogoutRedirectUris = null;
        }
        if (\array_key_exists('previousSecretExpiresAt', $data) && $data['previousSecretExpiresAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['previousSecretExpiresAt']);
            if (false === $date_1) {
                if (is_string($data['previousSecretExpiresAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['previousSecretExpiresAt'])) {
                    try {
                        $date_1 = new \DateTime($data['previousSecretExpiresAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['previousSecretExpiresAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['previousSecretExpiresAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->previousSecretExpiresAt = $date_1;
        }
        elseif (\array_key_exists('previousSecretExpiresAt', $data)) {
            $object->previousSecretExpiresAt = null;
        }
        if (\array_key_exists('previousSecretLastUsedAt', $data) && $data['previousSecretLastUsedAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['previousSecretLastUsedAt']);
            if (false === $date_2) {
                if (is_string($data['previousSecretLastUsedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['previousSecretLastUsedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['previousSecretLastUsedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['previousSecretLastUsedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['previousSecretLastUsedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->previousSecretLastUsedAt = $date_2;
        }
        elseif (\array_key_exists('previousSecretLastUsedAt', $data)) {
            $object->previousSecretLastUsedAt = null;
        }
        if (\array_key_exists('redirectUris', $data) && $data['redirectUris'] !== null) {
            $values_6 = [];
            foreach ($data['redirectUris'] as $value_6) {
                $values_6[] = $value_6;
            }
            $object->redirectUris = $values_6;
        }
        elseif (\array_key_exists('redirectUris', $data)) {
            $object->redirectUris = null;
        }
        if (\array_key_exists('serviceAccountPrincipalId', $data) && $data['serviceAccountPrincipalId'] !== null) {
            $object->serviceAccountPrincipalId = $data['serviceAccountPrincipalId'];
        }
        elseif (\array_key_exists('serviceAccountPrincipalId', $data)) {
            $object->serviceAccountPrincipalId = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_3 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_3) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_3 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_3;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('accessTokenSignedResponseAlg', get_object_vars($data)) && null !== ($data->accessTokenSignedResponseAlg ?? null)) {
            $dataArray['accessTokenSignedResponseAlg'] = $data->accessTokenSignedResponseAlg;
        }
        if (null !== ($data->active ?? null)) {
            $dataArray['active'] = $data->active;
        }
        if (null !== ($data->allowedOrigins ?? null)) {
            $values = [];
            foreach ($data->allowedOrigins as $value) {
                $values[] = $value;
            }
            $dataArray['allowedOrigins'] = $values;
        }
        if (null !== ($data->apiAccess ?? null)) {
            $dataArray['apiAccess'] = $data->apiAccess;
        }
        if (null !== ($data->applicationIds ?? null)) {
            $values_1 = [];
            foreach ($data->applicationIds as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['applicationIds'] = $values_1;
        }
        if (null !== ($data->applications ?? null)) {
            $values_2 = [];
            foreach ($data->applications as $value_2) {
                $normalized = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['applications'] = $values_2;
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->clientName ?? null)) {
            $dataArray['clientName'] = $data->clientName;
        }
        if (null !== ($data->clientType ?? null)) {
            $dataArray['clientType'] = $data->clientType;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->defaultScopes ?? null)) {
            $values_3 = [];
            foreach ($data->defaultScopes as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['defaultScopes'] = $values_3;
        }
        if (null !== ($data->grantTypes ?? null)) {
            $values_4 = [];
            foreach ($data->grantTypes as $value_4) {
                $values_4[] = $value_4;
            }
            $dataArray['grantTypes'] = $values_4;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->idTokenSignedResponseAlg ?? null)) {
            $dataArray['idTokenSignedResponseAlg'] = $data->idTokenSignedResponseAlg;
        }
        if (null !== ($data->pkceRequired ?? null)) {
            $dataArray['pkceRequired'] = $data->pkceRequired;
        }
        if (array_key_exists('portalAppId', get_object_vars($data)) && null !== ($data->portalAppId ?? null)) {
            $dataArray['portalAppId'] = $data->portalAppId;
        }
        if (array_key_exists('portalClientId', get_object_vars($data)) && null !== ($data->portalClientId ?? null)) {
            $dataArray['portalClientId'] = $data->portalClientId;
        }
        if (null !== ($data->postLogoutRedirectUris ?? null)) {
            $values_5 = [];
            foreach ($data->postLogoutRedirectUris as $value_5) {
                $values_5[] = $value_5;
            }
            $dataArray['postLogoutRedirectUris'] = $values_5;
        }
        if (array_key_exists('previousSecretExpiresAt', get_object_vars($data)) && null !== ($data->previousSecretExpiresAt ?? null)) {
            $dataArray['previousSecretExpiresAt'] = $data->previousSecretExpiresAt->format('000000' === $data->previousSecretExpiresAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('previousSecretLastUsedAt', get_object_vars($data)) && null !== ($data->previousSecretLastUsedAt ?? null)) {
            $dataArray['previousSecretLastUsedAt'] = $data->previousSecretLastUsedAt->format('000000' === $data->previousSecretLastUsedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->redirectUris ?? null)) {
            $values_6 = [];
            foreach ($data->redirectUris as $value_6) {
                $values_6[] = $value_6;
            }
            $dataArray['redirectUris'] = $values_6;
        }
        if (array_key_exists('serviceAccountPrincipalId', get_object_vars($data)) && null !== ($data->serviceAccountPrincipalId ?? null)) {
            $dataArray['serviceAccountPrincipalId'] = $data->serviceAccountPrincipalId;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\OAuthClientResponse::class => false];
    }
}