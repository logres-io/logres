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
class AuthConfigResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AuthConfigResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AuthConfigResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AuthConfigResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AuthConfigResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('authProvider', $data) && $data['authProvider'] !== null) {
            $object->authProvider = $data['authProvider'];
        }
        elseif (\array_key_exists('authProvider', $data)) {
            $object->authProvider = null;
        }
        if (\array_key_exists('configType', $data) && $data['configType'] !== null) {
            $object->configType = $data['configType'];
        }
        elseif (\array_key_exists('configType', $data)) {
            $object->configType = null;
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
        if (\array_key_exists('grantedClientIds', $data) && $data['grantedClientIds'] !== null) {
            $values_1 = [];
            foreach ($data['grantedClientIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->grantedClientIds = $values_1;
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
        if (\array_key_exists('oidcClientId', $data) && $data['oidcClientId'] !== null) {
            $object->oidcClientId = $data['oidcClientId'];
        }
        elseif (\array_key_exists('oidcClientId', $data)) {
            $object->oidcClientId = null;
        }
        if (\array_key_exists('oidcClientSecretRef', $data) && $data['oidcClientSecretRef'] !== null) {
            $object->oidcClientSecretRef = $data['oidcClientSecretRef'];
        }
        elseif (\array_key_exists('oidcClientSecretRef', $data)) {
            $object->oidcClientSecretRef = null;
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
        if (\array_key_exists('primaryClientId', $data) && $data['primaryClientId'] !== null) {
            $object->primaryClientId = $data['primaryClientId'];
        }
        elseif (\array_key_exists('primaryClientId', $data)) {
            $object->primaryClientId = null;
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
        if (null !== ($data->authProvider ?? null)) {
            $dataArray['authProvider'] = $data->authProvider;
        }
        if (null !== ($data->configType ?? null)) {
            $dataArray['configType'] = $data->configType;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->emailDomain ?? null)) {
            $dataArray['emailDomain'] = $data->emailDomain;
        }
        if (null !== ($data->grantedClientIds ?? null)) {
            $values_1 = [];
            foreach ($data->grantedClientIds as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['grantedClientIds'] = $values_1;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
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
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\AuthConfigResponse::class => false];
    }
}