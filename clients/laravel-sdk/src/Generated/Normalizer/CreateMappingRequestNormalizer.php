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
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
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
            $object->setDollarSchema($data['$schema']);
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data) && $data['$schema'] === null) {
            $object->setDollarSchema(null);
            unset($data['$schema']);
        }
        if (\array_key_exists('additionalClientIds', $data) && $data['additionalClientIds'] !== null) {
            $values = [];
            foreach ($data['additionalClientIds'] as $value) {
                $values[] = $value;
            }
            $object->setAdditionalClientIds($values);
            unset($data['additionalClientIds']);
        }
        elseif (\array_key_exists('additionalClientIds', $data) && $data['additionalClientIds'] === null) {
            $object->setAdditionalClientIds(null);
            unset($data['additionalClientIds']);
        }
        if (\array_key_exists('allowed2faMethods', $data) && $data['allowed2faMethods'] !== null) {
            $values_1 = [];
            foreach ($data['allowed2faMethods'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setAllowed2faMethods($values_1);
            unset($data['allowed2faMethods']);
        }
        elseif (\array_key_exists('allowed2faMethods', $data) && $data['allowed2faMethods'] === null) {
            $object->setAllowed2faMethods(null);
            unset($data['allowed2faMethods']);
        }
        if (\array_key_exists('autoCreateUsers', $data) && $data['autoCreateUsers'] !== null) {
            $object->setAutoCreateUsers($data['autoCreateUsers']);
            unset($data['autoCreateUsers']);
        }
        elseif (\array_key_exists('autoCreateUsers', $data) && $data['autoCreateUsers'] === null) {
            $object->setAutoCreateUsers(null);
            unset($data['autoCreateUsers']);
        }
        if (\array_key_exists('emailDomain', $data) && $data['emailDomain'] !== null) {
            $object->setEmailDomain($data['emailDomain']);
            unset($data['emailDomain']);
        }
        elseif (\array_key_exists('emailDomain', $data) && $data['emailDomain'] === null) {
            $object->setEmailDomain(null);
            unset($data['emailDomain']);
        }
        if (\array_key_exists('forceIdpLogin', $data) && $data['forceIdpLogin'] !== null) {
            $object->setForceIdpLogin($data['forceIdpLogin']);
            unset($data['forceIdpLogin']);
        }
        elseif (\array_key_exists('forceIdpLogin', $data) && $data['forceIdpLogin'] === null) {
            $object->setForceIdpLogin(null);
            unset($data['forceIdpLogin']);
        }
        if (\array_key_exists('grantedClientIds', $data) && $data['grantedClientIds'] !== null) {
            $values_2 = [];
            foreach ($data['grantedClientIds'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setGrantedClientIds($values_2);
            unset($data['grantedClientIds']);
        }
        elseif (\array_key_exists('grantedClientIds', $data) && $data['grantedClientIds'] === null) {
            $object->setGrantedClientIds(null);
            unset($data['grantedClientIds']);
        }
        if (\array_key_exists('identityProviderId', $data) && $data['identityProviderId'] !== null) {
            $object->setIdentityProviderId($data['identityProviderId']);
            unset($data['identityProviderId']);
        }
        elseif (\array_key_exists('identityProviderId', $data) && $data['identityProviderId'] === null) {
            $object->setIdentityProviderId(null);
            unset($data['identityProviderId']);
        }
        if (\array_key_exists('matchRequestedEmail', $data) && $data['matchRequestedEmail'] !== null) {
            $object->setMatchRequestedEmail($data['matchRequestedEmail']);
            unset($data['matchRequestedEmail']);
        }
        elseif (\array_key_exists('matchRequestedEmail', $data) && $data['matchRequestedEmail'] === null) {
            $object->setMatchRequestedEmail(null);
            unset($data['matchRequestedEmail']);
        }
        if (\array_key_exists('primaryClientId', $data) && $data['primaryClientId'] !== null) {
            $object->setPrimaryClientId($data['primaryClientId']);
            unset($data['primaryClientId']);
        }
        elseif (\array_key_exists('primaryClientId', $data) && $data['primaryClientId'] === null) {
            $object->setPrimaryClientId(null);
            unset($data['primaryClientId']);
        }
        if (\array_key_exists('rememberDeviceDays', $data) && $data['rememberDeviceDays'] !== null) {
            $object->setRememberDeviceDays($data['rememberDeviceDays']);
            unset($data['rememberDeviceDays']);
        }
        elseif (\array_key_exists('rememberDeviceDays', $data) && $data['rememberDeviceDays'] === null) {
            $object->setRememberDeviceDays(null);
            unset($data['rememberDeviceDays']);
        }
        if (\array_key_exists('rememberDeviceEnabled', $data) && $data['rememberDeviceEnabled'] !== null) {
            $object->setRememberDeviceEnabled($data['rememberDeviceEnabled']);
            unset($data['rememberDeviceEnabled']);
        }
        elseif (\array_key_exists('rememberDeviceEnabled', $data) && $data['rememberDeviceEnabled'] === null) {
            $object->setRememberDeviceEnabled(null);
            unset($data['rememberDeviceEnabled']);
        }
        if (\array_key_exists('require2fa', $data) && $data['require2fa'] !== null) {
            $object->setRequire2fa($data['require2fa']);
            unset($data['require2fa']);
        }
        elseif (\array_key_exists('require2fa', $data) && $data['require2fa'] === null) {
            $object->setRequire2fa(null);
            unset($data['require2fa']);
        }
        if (\array_key_exists('requiredOidcTenantId', $data) && $data['requiredOidcTenantId'] !== null) {
            $object->setRequiredOidcTenantId($data['requiredOidcTenantId']);
            unset($data['requiredOidcTenantId']);
        }
        elseif (\array_key_exists('requiredOidcTenantId', $data) && $data['requiredOidcTenantId'] === null) {
            $object->setRequiredOidcTenantId(null);
            unset($data['requiredOidcTenantId']);
        }
        if (\array_key_exists('scopeType', $data) && $data['scopeType'] !== null) {
            $object->setScopeType($data['scopeType']);
            unset($data['scopeType']);
        }
        elseif (\array_key_exists('scopeType', $data) && $data['scopeType'] === null) {
            $object->setScopeType(null);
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
        if ($data->isInitialized('additionalClientIds') && null !== $data->getAdditionalClientIds()) {
            $values = [];
            foreach ($data->getAdditionalClientIds() as $value) {
                $values[] = $value;
            }
            $dataArray['additionalClientIds'] = $values;
        }
        if ($data->isInitialized('allowed2faMethods') && null !== $data->getAllowed2faMethods()) {
            $values_1 = [];
            foreach ($data->getAllowed2faMethods() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['allowed2faMethods'] = $values_1;
        }
        if ($data->isInitialized('autoCreateUsers') && null !== $data->getAutoCreateUsers()) {
            $dataArray['autoCreateUsers'] = $data->getAutoCreateUsers();
        }
        $dataArray['emailDomain'] = $data->getEmailDomain();
        if ($data->isInitialized('forceIdpLogin') && null !== $data->getForceIdpLogin()) {
            $dataArray['forceIdpLogin'] = $data->getForceIdpLogin();
        }
        if ($data->isInitialized('grantedClientIds') && null !== $data->getGrantedClientIds()) {
            $values_2 = [];
            foreach ($data->getGrantedClientIds() as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['grantedClientIds'] = $values_2;
        }
        $dataArray['identityProviderId'] = $data->getIdentityProviderId();
        if ($data->isInitialized('matchRequestedEmail') && null !== $data->getMatchRequestedEmail()) {
            $dataArray['matchRequestedEmail'] = $data->getMatchRequestedEmail();
        }
        if ($data->isInitialized('primaryClientId') && null !== $data->getPrimaryClientId()) {
            $dataArray['primaryClientId'] = $data->getPrimaryClientId();
        }
        if ($data->isInitialized('rememberDeviceDays') && null !== $data->getRememberDeviceDays()) {
            $dataArray['rememberDeviceDays'] = $data->getRememberDeviceDays();
        }
        if ($data->isInitialized('rememberDeviceEnabled') && null !== $data->getRememberDeviceEnabled()) {
            $dataArray['rememberDeviceEnabled'] = $data->getRememberDeviceEnabled();
        }
        if ($data->isInitialized('require2fa') && null !== $data->getRequire2fa()) {
            $dataArray['require2fa'] = $data->getRequire2fa();
        }
        if ($data->isInitialized('requiredOidcTenantId') && null !== $data->getRequiredOidcTenantId()) {
            $dataArray['requiredOidcTenantId'] = $data->getRequiredOidcTenantId();
        }
        $dataArray['scopeType'] = $data->getScopeType();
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