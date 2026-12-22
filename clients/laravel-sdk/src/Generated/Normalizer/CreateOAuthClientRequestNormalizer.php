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
class CreateOAuthClientRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateOAuthClientRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateOAuthClientRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateOAuthClientRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateOAuthClientRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('apiAccess', $data) && \is_int($data['apiAccess'])) {
            $data['apiAccess'] = (bool) $data['apiAccess'];
        }
        if (\array_key_exists('pkceRequired', $data) && \is_int($data['pkceRequired'])) {
            $data['pkceRequired'] = (bool) $data['pkceRequired'];
        }
        if (\array_key_exists('publishCredentials', $data) && \is_int($data['publishCredentials'])) {
            $data['publishCredentials'] = (bool) $data['publishCredentials'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('accessTokenSignedResponseAlg', $data) && $data['accessTokenSignedResponseAlg'] !== null) {
            $object->accessTokenSignedResponseAlg = $data['accessTokenSignedResponseAlg'];
            unset($data['accessTokenSignedResponseAlg']);
        }
        elseif (\array_key_exists('accessTokenSignedResponseAlg', $data)) {
            $object->accessTokenSignedResponseAlg = null;
            unset($data['accessTokenSignedResponseAlg']);
        }
        if (\array_key_exists('allowedOrigins', $data) && $data['allowedOrigins'] !== null) {
            $values = [];
            foreach ($data['allowedOrigins'] as $value) {
                $values[] = $value;
            }
            $object->allowedOrigins = $values;
            unset($data['allowedOrigins']);
        }
        elseif (\array_key_exists('allowedOrigins', $data)) {
            $object->allowedOrigins = null;
            unset($data['allowedOrigins']);
        }
        if (\array_key_exists('apiAccess', $data) && $data['apiAccess'] !== null) {
            $object->apiAccess = $data['apiAccess'];
            unset($data['apiAccess']);
        }
        elseif (\array_key_exists('apiAccess', $data)) {
            $object->apiAccess = null;
            unset($data['apiAccess']);
        }
        if (\array_key_exists('applicationIds', $data) && $data['applicationIds'] !== null) {
            $values_1 = [];
            foreach ($data['applicationIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->applicationIds = $values_1;
            unset($data['applicationIds']);
        }
        elseif (\array_key_exists('applicationIds', $data)) {
            $object->applicationIds = null;
            unset($data['applicationIds']);
        }
        if (\array_key_exists('clientName', $data) && $data['clientName'] !== null) {
            $object->clientName = $data['clientName'];
            unset($data['clientName']);
        }
        elseif (\array_key_exists('clientName', $data)) {
            $object->clientName = null;
            unset($data['clientName']);
        }
        if (\array_key_exists('clientType', $data) && $data['clientType'] !== null) {
            $object->clientType = $data['clientType'];
            unset($data['clientType']);
        }
        elseif (\array_key_exists('clientType', $data)) {
            $object->clientType = null;
            unset($data['clientType']);
        }
        if (\array_key_exists('defaultScopes', $data) && $data['defaultScopes'] !== null) {
            $values_2 = [];
            foreach ($data['defaultScopes'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->defaultScopes = $values_2;
            unset($data['defaultScopes']);
        }
        elseif (\array_key_exists('defaultScopes', $data)) {
            $object->defaultScopes = null;
            unset($data['defaultScopes']);
        }
        if (\array_key_exists('grantTypes', $data) && $data['grantTypes'] !== null) {
            $values_3 = [];
            foreach ($data['grantTypes'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->grantTypes = $values_3;
            unset($data['grantTypes']);
        }
        elseif (\array_key_exists('grantTypes', $data)) {
            $object->grantTypes = null;
            unset($data['grantTypes']);
        }
        if (\array_key_exists('idTokenSignedResponseAlg', $data) && $data['idTokenSignedResponseAlg'] !== null) {
            $object->idTokenSignedResponseAlg = $data['idTokenSignedResponseAlg'];
            unset($data['idTokenSignedResponseAlg']);
        }
        elseif (\array_key_exists('idTokenSignedResponseAlg', $data)) {
            $object->idTokenSignedResponseAlg = null;
            unset($data['idTokenSignedResponseAlg']);
        }
        if (\array_key_exists('pkceRequired', $data) && $data['pkceRequired'] !== null) {
            $object->pkceRequired = $data['pkceRequired'];
            unset($data['pkceRequired']);
        }
        elseif (\array_key_exists('pkceRequired', $data)) {
            $object->pkceRequired = null;
            unset($data['pkceRequired']);
        }
        if (\array_key_exists('portalAppId', $data) && $data['portalAppId'] !== null) {
            $object->portalAppId = $data['portalAppId'];
            unset($data['portalAppId']);
        }
        elseif (\array_key_exists('portalAppId', $data)) {
            $object->portalAppId = null;
            unset($data['portalAppId']);
        }
        if (\array_key_exists('portalClientId', $data) && $data['portalClientId'] !== null) {
            $object->portalClientId = $data['portalClientId'];
            unset($data['portalClientId']);
        }
        elseif (\array_key_exists('portalClientId', $data)) {
            $object->portalClientId = null;
            unset($data['portalClientId']);
        }
        if (\array_key_exists('postLogoutRedirectUris', $data) && $data['postLogoutRedirectUris'] !== null) {
            $values_4 = [];
            foreach ($data['postLogoutRedirectUris'] as $value_4) {
                $values_4[] = $value_4;
            }
            $object->postLogoutRedirectUris = $values_4;
            unset($data['postLogoutRedirectUris']);
        }
        elseif (\array_key_exists('postLogoutRedirectUris', $data)) {
            $object->postLogoutRedirectUris = null;
            unset($data['postLogoutRedirectUris']);
        }
        if (\array_key_exists('principalId', $data) && $data['principalId'] !== null) {
            $object->principalId = $data['principalId'];
            unset($data['principalId']);
        }
        elseif (\array_key_exists('principalId', $data)) {
            $object->principalId = null;
            unset($data['principalId']);
        }
        if (\array_key_exists('publishBasePath', $data) && $data['publishBasePath'] !== null) {
            $object->publishBasePath = $data['publishBasePath'];
            unset($data['publishBasePath']);
        }
        elseif (\array_key_exists('publishBasePath', $data)) {
            $object->publishBasePath = null;
            unset($data['publishBasePath']);
        }
        if (\array_key_exists('publishCredentials', $data) && $data['publishCredentials'] !== null) {
            $object->publishCredentials = $data['publishCredentials'];
            unset($data['publishCredentials']);
        }
        elseif (\array_key_exists('publishCredentials', $data)) {
            $object->publishCredentials = null;
            unset($data['publishCredentials']);
        }
        if (\array_key_exists('redirectUris', $data) && $data['redirectUris'] !== null) {
            $values_5 = [];
            foreach ($data['redirectUris'] as $value_5) {
                $values_5[] = $value_5;
            }
            $object->redirectUris = $values_5;
            unset($data['redirectUris']);
        }
        elseif (\array_key_exists('redirectUris', $data)) {
            $object->redirectUris = null;
            unset($data['redirectUris']);
        }
        foreach ($data as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_6;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('accessTokenSignedResponseAlg', get_object_vars($data)) && null !== ($data->accessTokenSignedResponseAlg ?? null)) {
            $dataArray['accessTokenSignedResponseAlg'] = $data->accessTokenSignedResponseAlg;
        }
        if (array_key_exists('allowedOrigins', get_object_vars($data)) && null !== ($data->allowedOrigins ?? null)) {
            $values = [];
            foreach ($data->allowedOrigins as $value) {
                $values[] = $value;
            }
            $dataArray['allowedOrigins'] = $values;
        }
        if (array_key_exists('apiAccess', get_object_vars($data)) && null !== ($data->apiAccess ?? null)) {
            $dataArray['apiAccess'] = $data->apiAccess;
        }
        if (array_key_exists('applicationIds', get_object_vars($data)) && null !== ($data->applicationIds ?? null)) {
            $values_1 = [];
            foreach ($data->applicationIds as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['applicationIds'] = $values_1;
        }
        if (null !== ($data->clientName ?? null)) {
            $dataArray['clientName'] = $data->clientName;
        }
        if (null !== ($data->clientType ?? null)) {
            $dataArray['clientType'] = $data->clientType;
        }
        if (array_key_exists('defaultScopes', get_object_vars($data)) && null !== ($data->defaultScopes ?? null)) {
            $values_2 = [];
            foreach ($data->defaultScopes as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['defaultScopes'] = $values_2;
        }
        if (array_key_exists('grantTypes', get_object_vars($data)) && null !== ($data->grantTypes ?? null)) {
            $values_3 = [];
            foreach ($data->grantTypes as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['grantTypes'] = $values_3;
        }
        if (array_key_exists('idTokenSignedResponseAlg', get_object_vars($data)) && null !== ($data->idTokenSignedResponseAlg ?? null)) {
            $dataArray['idTokenSignedResponseAlg'] = $data->idTokenSignedResponseAlg;
        }
        if (array_key_exists('pkceRequired', get_object_vars($data)) && null !== ($data->pkceRequired ?? null)) {
            $dataArray['pkceRequired'] = $data->pkceRequired;
        }
        if (array_key_exists('portalAppId', get_object_vars($data)) && null !== ($data->portalAppId ?? null)) {
            $dataArray['portalAppId'] = $data->portalAppId;
        }
        if (array_key_exists('portalClientId', get_object_vars($data)) && null !== ($data->portalClientId ?? null)) {
            $dataArray['portalClientId'] = $data->portalClientId;
        }
        if (array_key_exists('postLogoutRedirectUris', get_object_vars($data)) && null !== ($data->postLogoutRedirectUris ?? null)) {
            $values_4 = [];
            foreach ($data->postLogoutRedirectUris as $value_4) {
                $values_4[] = $value_4;
            }
            $dataArray['postLogoutRedirectUris'] = $values_4;
        }
        if (array_key_exists('principalId', get_object_vars($data)) && null !== ($data->principalId ?? null)) {
            $dataArray['principalId'] = $data->principalId;
        }
        if (array_key_exists('publishBasePath', get_object_vars($data)) && null !== ($data->publishBasePath ?? null)) {
            $dataArray['publishBasePath'] = $data->publishBasePath;
        }
        if (array_key_exists('publishCredentials', get_object_vars($data)) && null !== ($data->publishCredentials ?? null)) {
            $dataArray['publishCredentials'] = $data->publishCredentials;
        }
        if (array_key_exists('redirectUris', get_object_vars($data)) && null !== ($data->redirectUris ?? null)) {
            $values_5 = [];
            foreach ($data->redirectUris as $value_5) {
                $values_5[] = $value_5;
            }
            $dataArray['redirectUris'] = $values_5;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CreateOAuthClientRequest::class => false];
    }
}