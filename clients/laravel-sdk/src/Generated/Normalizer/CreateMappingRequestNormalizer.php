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
class CreateMappingRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateMappingRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateMappingRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateMappingRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateMappingRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('allowed2faMethods', $data) && $data['allowed2faMethods'] !== null) {
            $values_1 = [];
            foreach ($data['allowed2faMethods'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->allowed2faMethods = $values_1;
            unset($data['allowed2faMethods']);
        }
        elseif (\array_key_exists('allowed2faMethods', $data)) {
            $object->allowed2faMethods = null;
            unset($data['allowed2faMethods']);
        }
        if (\array_key_exists('autoCreateUsers', $data) && $data['autoCreateUsers'] !== null) {
            $object->autoCreateUsers = $data['autoCreateUsers'];
            unset($data['autoCreateUsers']);
        }
        elseif (\array_key_exists('autoCreateUsers', $data)) {
            $object->autoCreateUsers = null;
            unset($data['autoCreateUsers']);
        }
        if (\array_key_exists('emailDomain', $data) && $data['emailDomain'] !== null) {
            $object->emailDomain = $data['emailDomain'];
            unset($data['emailDomain']);
        }
        elseif (\array_key_exists('emailDomain', $data)) {
            $object->emailDomain = null;
            unset($data['emailDomain']);
        }
        if (\array_key_exists('forceIdpLogin', $data) && $data['forceIdpLogin'] !== null) {
            $object->forceIdpLogin = $data['forceIdpLogin'];
            unset($data['forceIdpLogin']);
        }
        elseif (\array_key_exists('forceIdpLogin', $data)) {
            $object->forceIdpLogin = null;
            unset($data['forceIdpLogin']);
        }
        if (\array_key_exists('grantedClientIds', $data) && $data['grantedClientIds'] !== null) {
            $values_2 = [];
            foreach ($data['grantedClientIds'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->grantedClientIds = $values_2;
            unset($data['grantedClientIds']);
        }
        elseif (\array_key_exists('grantedClientIds', $data)) {
            $object->grantedClientIds = null;
            unset($data['grantedClientIds']);
        }
        if (\array_key_exists('identityProviderId', $data) && $data['identityProviderId'] !== null) {
            $object->identityProviderId = $data['identityProviderId'];
            unset($data['identityProviderId']);
        }
        elseif (\array_key_exists('identityProviderId', $data)) {
            $object->identityProviderId = null;
            unset($data['identityProviderId']);
        }
        if (\array_key_exists('matchRequestedEmail', $data) && $data['matchRequestedEmail'] !== null) {
            $object->matchRequestedEmail = $data['matchRequestedEmail'];
            unset($data['matchRequestedEmail']);
        }
        elseif (\array_key_exists('matchRequestedEmail', $data)) {
            $object->matchRequestedEmail = null;
            unset($data['matchRequestedEmail']);
        }
        if (\array_key_exists('primaryClientId', $data) && $data['primaryClientId'] !== null) {
            $object->primaryClientId = $data['primaryClientId'];
            unset($data['primaryClientId']);
        }
        elseif (\array_key_exists('primaryClientId', $data)) {
            $object->primaryClientId = null;
            unset($data['primaryClientId']);
        }
        if (\array_key_exists('rememberDeviceDays', $data) && $data['rememberDeviceDays'] !== null) {
            $object->rememberDeviceDays = $data['rememberDeviceDays'];
            unset($data['rememberDeviceDays']);
        }
        elseif (\array_key_exists('rememberDeviceDays', $data)) {
            $object->rememberDeviceDays = null;
            unset($data['rememberDeviceDays']);
        }
        if (\array_key_exists('rememberDeviceEnabled', $data) && $data['rememberDeviceEnabled'] !== null) {
            $object->rememberDeviceEnabled = $data['rememberDeviceEnabled'];
            unset($data['rememberDeviceEnabled']);
        }
        elseif (\array_key_exists('rememberDeviceEnabled', $data)) {
            $object->rememberDeviceEnabled = null;
            unset($data['rememberDeviceEnabled']);
        }
        if (\array_key_exists('require2fa', $data) && $data['require2fa'] !== null) {
            $object->require2fa = $data['require2fa'];
            unset($data['require2fa']);
        }
        elseif (\array_key_exists('require2fa', $data)) {
            $object->require2fa = null;
            unset($data['require2fa']);
        }
        if (\array_key_exists('requiredOidcTenantId', $data) && $data['requiredOidcTenantId'] !== null) {
            $object->requiredOidcTenantId = $data['requiredOidcTenantId'];
            unset($data['requiredOidcTenantId']);
        }
        elseif (\array_key_exists('requiredOidcTenantId', $data)) {
            $object->requiredOidcTenantId = null;
            unset($data['requiredOidcTenantId']);
        }
        if (\array_key_exists('scopeType', $data) && $data['scopeType'] !== null) {
            $object->scopeType = $data['scopeType'];
            unset($data['scopeType']);
        }
        elseif (\array_key_exists('scopeType', $data)) {
            $object->scopeType = null;
            unset($data['scopeType']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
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
        if (array_key_exists('allowed2faMethods', get_object_vars($data)) && null !== ($data->allowed2faMethods ?? null)) {
            $values_1 = [];
            foreach ($data->allowed2faMethods as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['allowed2faMethods'] = $values_1;
        }
        if (array_key_exists('autoCreateUsers', get_object_vars($data)) && null !== ($data->autoCreateUsers ?? null)) {
            $dataArray['autoCreateUsers'] = $data->autoCreateUsers;
        }
        if (null !== ($data->emailDomain ?? null)) {
            $dataArray['emailDomain'] = $data->emailDomain;
        }
        if (array_key_exists('forceIdpLogin', get_object_vars($data)) && null !== ($data->forceIdpLogin ?? null)) {
            $dataArray['forceIdpLogin'] = $data->forceIdpLogin;
        }
        if (array_key_exists('grantedClientIds', get_object_vars($data)) && null !== ($data->grantedClientIds ?? null)) {
            $values_2 = [];
            foreach ($data->grantedClientIds as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['grantedClientIds'] = $values_2;
        }
        if (null !== ($data->identityProviderId ?? null)) {
            $dataArray['identityProviderId'] = $data->identityProviderId;
        }
        if (array_key_exists('matchRequestedEmail', get_object_vars($data)) && null !== ($data->matchRequestedEmail ?? null)) {
            $dataArray['matchRequestedEmail'] = $data->matchRequestedEmail;
        }
        if (array_key_exists('primaryClientId', get_object_vars($data)) && null !== ($data->primaryClientId ?? null)) {
            $dataArray['primaryClientId'] = $data->primaryClientId;
        }
        if (array_key_exists('rememberDeviceDays', get_object_vars($data)) && null !== ($data->rememberDeviceDays ?? null)) {
            $dataArray['rememberDeviceDays'] = $data->rememberDeviceDays;
        }
        if (array_key_exists('rememberDeviceEnabled', get_object_vars($data)) && null !== ($data->rememberDeviceEnabled ?? null)) {
            $dataArray['rememberDeviceEnabled'] = $data->rememberDeviceEnabled;
        }
        if (array_key_exists('require2fa', get_object_vars($data)) && null !== ($data->require2fa ?? null)) {
            $dataArray['require2fa'] = $data->require2fa;
        }
        if (array_key_exists('requiredOidcTenantId', get_object_vars($data)) && null !== ($data->requiredOidcTenantId ?? null)) {
            $dataArray['requiredOidcTenantId'] = $data->requiredOidcTenantId;
        }
        if (null !== ($data->scopeType ?? null)) {
            $dataArray['scopeType'] = $data->scopeType;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CreateMappingRequest::class => false];
    }
}