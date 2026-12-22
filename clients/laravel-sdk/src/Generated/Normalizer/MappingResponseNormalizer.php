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
class MappingResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\MappingResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\MappingResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\MappingResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\MappingResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('autoCreateUsers', $data) && \is_int($data['autoCreateUsers'])) {
            $data['autoCreateUsers'] = (bool) $data['autoCreateUsers'];
        }
        if (\array_key_exists('forceIdpLogin', $data) && \is_int($data['forceIdpLogin'])) {
            $data['forceIdpLogin'] = (bool) $data['forceIdpLogin'];
        }
        if (\array_key_exists('matchRequestedEmail', $data) && \is_int($data['matchRequestedEmail'])) {
            $data['matchRequestedEmail'] = (bool) $data['matchRequestedEmail'];
        }
        if (\array_key_exists('rememberDeviceEnabled', $data) && \is_int($data['rememberDeviceEnabled'])) {
            $data['rememberDeviceEnabled'] = (bool) $data['rememberDeviceEnabled'];
        }
        if (\array_key_exists('require2fa', $data) && \is_int($data['require2fa'])) {
            $data['require2fa'] = (bool) $data['require2fa'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('additionalClientIds', $data) && $data['additionalClientIds'] !== null) {
            $values = [];
            foreach ($data['additionalClientIds'] as $value) {
                $values[] = $value;
            }
            $object->additionalClientIds = $values;
        }
        elseif (\array_key_exists('additionalClientIds', $data)) {
            $object->additionalClientIds = null;
        }
        if (\array_key_exists('allowed2faMethods', $data) && $data['allowed2faMethods'] !== null) {
            $values_1 = [];
            foreach ($data['allowed2faMethods'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->allowed2faMethods = $values_1;
        }
        elseif (\array_key_exists('allowed2faMethods', $data)) {
            $object->allowed2faMethods = null;
        }
        if (\array_key_exists('autoCreateUsers', $data) && $data['autoCreateUsers'] !== null) {
            $object->autoCreateUsers = $data['autoCreateUsers'];
        }
        elseif (\array_key_exists('autoCreateUsers', $data)) {
            $object->autoCreateUsers = null;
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
        if (\array_key_exists('emailDomain', $data) && $data['emailDomain'] !== null) {
            $object->emailDomain = $data['emailDomain'];
        }
        elseif (\array_key_exists('emailDomain', $data)) {
            $object->emailDomain = null;
        }
        if (\array_key_exists('forceIdpLogin', $data) && $data['forceIdpLogin'] !== null) {
            $object->forceIdpLogin = $data['forceIdpLogin'];
        }
        elseif (\array_key_exists('forceIdpLogin', $data)) {
            $object->forceIdpLogin = null;
        }
        if (\array_key_exists('grantedClientIds', $data) && $data['grantedClientIds'] !== null) {
            $values_2 = [];
            foreach ($data['grantedClientIds'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->grantedClientIds = $values_2;
        }
        elseif (\array_key_exists('grantedClientIds', $data)) {
            $object->grantedClientIds = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('identityProviderId', $data) && $data['identityProviderId'] !== null) {
            $object->identityProviderId = $data['identityProviderId'];
        }
        elseif (\array_key_exists('identityProviderId', $data)) {
            $object->identityProviderId = null;
        }
        if (\array_key_exists('identityProviderName', $data) && $data['identityProviderName'] !== null) {
            $object->identityProviderName = $data['identityProviderName'];
        }
        elseif (\array_key_exists('identityProviderName', $data)) {
            $object->identityProviderName = null;
        }
        if (\array_key_exists('matchRequestedEmail', $data) && $data['matchRequestedEmail'] !== null) {
            $object->matchRequestedEmail = $data['matchRequestedEmail'];
        }
        elseif (\array_key_exists('matchRequestedEmail', $data)) {
            $object->matchRequestedEmail = null;
        }
        if (\array_key_exists('primaryClientId', $data) && $data['primaryClientId'] !== null) {
            $object->primaryClientId = $data['primaryClientId'];
        }
        elseif (\array_key_exists('primaryClientId', $data)) {
            $object->primaryClientId = null;
        }
        if (\array_key_exists('rememberDeviceDays', $data) && $data['rememberDeviceDays'] !== null) {
            $object->rememberDeviceDays = $data['rememberDeviceDays'];
        }
        elseif (\array_key_exists('rememberDeviceDays', $data)) {
            $object->rememberDeviceDays = null;
        }
        if (\array_key_exists('rememberDeviceEnabled', $data) && $data['rememberDeviceEnabled'] !== null) {
            $object->rememberDeviceEnabled = $data['rememberDeviceEnabled'];
        }
        elseif (\array_key_exists('rememberDeviceEnabled', $data)) {
            $object->rememberDeviceEnabled = null;
        }
        if (\array_key_exists('require2fa', $data) && $data['require2fa'] !== null) {
            $object->require2fa = $data['require2fa'];
        }
        elseif (\array_key_exists('require2fa', $data)) {
            $object->require2fa = null;
        }
        if (\array_key_exists('requiredOidcTenantId', $data) && $data['requiredOidcTenantId'] !== null) {
            $object->requiredOidcTenantId = $data['requiredOidcTenantId'];
        }
        elseif (\array_key_exists('requiredOidcTenantId', $data)) {
            $object->requiredOidcTenantId = null;
        }
        if (\array_key_exists('scopeType', $data) && $data['scopeType'] !== null) {
            $object->scopeType = $data['scopeType'];
        }
        elseif (\array_key_exists('scopeType', $data)) {
            $object->scopeType = null;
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
        if (null !== ($data->additionalClientIds ?? null)) {
            $values = [];
            foreach ($data->additionalClientIds as $value) {
                $values[] = $value;
            }
            $dataArray['additionalClientIds'] = $values;
        }
        if (null !== ($data->allowed2faMethods ?? null)) {
            $values_1 = [];
            foreach ($data->allowed2faMethods as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['allowed2faMethods'] = $values_1;
        }
        if (null !== ($data->autoCreateUsers ?? null)) {
            $dataArray['autoCreateUsers'] = $data->autoCreateUsers;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->emailDomain ?? null)) {
            $dataArray['emailDomain'] = $data->emailDomain;
        }
        if (null !== ($data->forceIdpLogin ?? null)) {
            $dataArray['forceIdpLogin'] = $data->forceIdpLogin;
        }
        if (null !== ($data->grantedClientIds ?? null)) {
            $values_2 = [];
            foreach ($data->grantedClientIds as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['grantedClientIds'] = $values_2;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->identityProviderId ?? null)) {
            $dataArray['identityProviderId'] = $data->identityProviderId;
        }
        if (array_key_exists('identityProviderName', get_object_vars($data)) && null !== ($data->identityProviderName ?? null)) {
            $dataArray['identityProviderName'] = $data->identityProviderName;
        }
        if (null !== ($data->matchRequestedEmail ?? null)) {
            $dataArray['matchRequestedEmail'] = $data->matchRequestedEmail;
        }
        if (array_key_exists('primaryClientId', get_object_vars($data)) && null !== ($data->primaryClientId ?? null)) {
            $dataArray['primaryClientId'] = $data->primaryClientId;
        }
        if (null !== ($data->rememberDeviceDays ?? null)) {
            $dataArray['rememberDeviceDays'] = $data->rememberDeviceDays;
        }
        if (null !== ($data->rememberDeviceEnabled ?? null)) {
            $dataArray['rememberDeviceEnabled'] = $data->rememberDeviceEnabled;
        }
        if (null !== ($data->require2fa ?? null)) {
            $dataArray['require2fa'] = $data->require2fa;
        }
        if (array_key_exists('requiredOidcTenantId', get_object_vars($data)) && null !== ($data->requiredOidcTenantId ?? null)) {
            $dataArray['requiredOidcTenantId'] = $data->requiredOidcTenantId;
        }
        if (null !== ($data->scopeType ?? null)) {
            $dataArray['scopeType'] = $data->scopeType;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\MappingResponse::class => false];
    }
}