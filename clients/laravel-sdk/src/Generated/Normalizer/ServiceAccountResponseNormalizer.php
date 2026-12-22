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
class ServiceAccountResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ServiceAccountResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ServiceAccountResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ServiceAccountResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ServiceAccountResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('active', $data) && $data['active'] !== null) {
            $object->active = $data['active'];
        }
        elseif (\array_key_exists('active', $data)) {
            $object->active = null;
        }
        if (\array_key_exists('applicationId', $data) && $data['applicationId'] !== null) {
            $object->applicationId = $data['applicationId'];
        }
        elseif (\array_key_exists('applicationId', $data)) {
            $object->applicationId = null;
        }
        if (\array_key_exists('authType', $data) && $data['authType'] !== null) {
            $object->authType = $data['authType'];
        }
        elseif (\array_key_exists('authType', $data)) {
            $object->authType = null;
        }
        if (\array_key_exists('clientIds', $data) && $data['clientIds'] !== null) {
            $values = [];
            foreach ($data['clientIds'] as $value) {
                $values[] = $value;
            }
            $object->clientIds = $values;
        }
        elseif (\array_key_exists('clientIds', $data)) {
            $object->clientIds = null;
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
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('lastUsedAt', $data) && $data['lastUsedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastUsedAt']);
            if (false === $date_1) {
                if (is_string($data['lastUsedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastUsedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['lastUsedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastUsedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['lastUsedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastUsedAt = $date_1;
        }
        elseif (\array_key_exists('lastUsedAt', $data)) {
            $object->lastUsedAt = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('oauthClientId', $data) && $data['oauthClientId'] !== null) {
            $object->oauthClientId = $data['oauthClientId'];
        }
        elseif (\array_key_exists('oauthClientId', $data)) {
            $object->oauthClientId = null;
        }
        if (\array_key_exists('principalId', $data) && $data['principalId'] !== null) {
            $object->principalId = $data['principalId'];
        }
        elseif (\array_key_exists('principalId', $data)) {
            $object->principalId = null;
        }
        if (\array_key_exists('roles', $data) && $data['roles'] !== null) {
            $values_1 = [];
            foreach ($data['roles'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->roles = $values_1;
        }
        elseif (\array_key_exists('roles', $data)) {
            $object->roles = null;
        }
        if (\array_key_exists('scope', $data) && $data['scope'] !== null) {
            $object->scope = $data['scope'];
        }
        elseif (\array_key_exists('scope', $data)) {
            $object->scope = null;
        }
        if (\array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_2) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_2;
        }
        elseif (\array_key_exists('updatedAt', $data)) {
            $object->updatedAt = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->active ?? null)) {
            $dataArray['active'] = $data->active;
        }
        if (array_key_exists('applicationId', get_object_vars($data)) && null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (null !== ($data->authType ?? null)) {
            $dataArray['authType'] = $data->authType;
        }
        if (null !== ($data->clientIds ?? null)) {
            $values = [];
            foreach ($data->clientIds as $value) {
                $values[] = $value;
            }
            $dataArray['clientIds'] = $values;
        }
        if (null !== ($data->code ?? null)) {
            $dataArray['code'] = $data->code;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('lastUsedAt', get_object_vars($data)) && null !== ($data->lastUsedAt ?? null)) {
            $dataArray['lastUsedAt'] = $data->lastUsedAt->format('000000' === $data->lastUsedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('oauthClientId', get_object_vars($data)) && null !== ($data->oauthClientId ?? null)) {
            $dataArray['oauthClientId'] = $data->oauthClientId;
        }
        if (array_key_exists('principalId', get_object_vars($data)) && null !== ($data->principalId ?? null)) {
            $dataArray['principalId'] = $data->principalId;
        }
        if (null !== ($data->roles ?? null)) {
            $values_1 = [];
            foreach ($data->roles as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['roles'] = $values_1;
        }
        if (array_key_exists('scope', get_object_vars($data)) && null !== ($data->scope ?? null)) {
            $dataArray['scope'] = $data->scope;
        }
        if (null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ServiceAccountResponse::class => false];
    }
}