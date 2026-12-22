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
class PrincipalResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PrincipalResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PrincipalResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PrincipalResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PrincipalResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('hasDeveloperCredential', $data) && \is_int($data['hasDeveloperCredential'])) {
            $data['hasDeveloperCredential'] = (bool) $data['hasDeveloperCredential'];
        }
        if (\array_key_exists('isAnchorUser', $data) && \is_int($data['isAnchorUser'])) {
            $data['isAnchorUser'] = (bool) $data['isAnchorUser'];
        }
        if (\array_key_exists('passwordChangeRequired', $data) && \is_int($data['passwordChangeRequired'])) {
            $data['passwordChangeRequired'] = (bool) $data['passwordChangeRequired'];
        }
        if (\array_key_exists('sharedAccount', $data) && \is_int($data['sharedAccount'])) {
            $data['sharedAccount'] = (bool) $data['sharedAccount'];
        }
        if (\array_key_exists('synthetic', $data) && \is_int($data['synthetic'])) {
            $data['synthetic'] = (bool) $data['synthetic'];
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
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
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
        if (\array_key_exists('developerCredentialUpdatedAt', $data) && $data['developerCredentialUpdatedAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['developerCredentialUpdatedAt']);
            if (false === $date_1) {
                if (is_string($data['developerCredentialUpdatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['developerCredentialUpdatedAt'])) {
                    try {
                        $date_1 = new \DateTime($data['developerCredentialUpdatedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['developerCredentialUpdatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['developerCredentialUpdatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->developerCredentialUpdatedAt = $date_1;
        }
        elseif (\array_key_exists('developerCredentialUpdatedAt', $data)) {
            $object->developerCredentialUpdatedAt = null;
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->email = $data['email'];
        }
        elseif (\array_key_exists('email', $data)) {
            $object->email = null;
        }
        if (\array_key_exists('generatedPassword', $data) && $data['generatedPassword'] !== null) {
            $object->generatedPassword = $data['generatedPassword'];
        }
        elseif (\array_key_exists('generatedPassword', $data)) {
            $object->generatedPassword = null;
        }
        if (\array_key_exists('grantedClientIds', $data) && $data['grantedClientIds'] !== null) {
            $values = [];
            foreach ($data['grantedClientIds'] as $value) {
                $values[] = $value;
            }
            $object->grantedClientIds = $values;
        }
        elseif (\array_key_exists('grantedClientIds', $data)) {
            $object->grantedClientIds = null;
        }
        if (\array_key_exists('hasDeveloperCredential', $data) && $data['hasDeveloperCredential'] !== null) {
            $object->hasDeveloperCredential = $data['hasDeveloperCredential'];
        }
        elseif (\array_key_exists('hasDeveloperCredential', $data)) {
            $object->hasDeveloperCredential = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('idpType', $data) && $data['idpType'] !== null) {
            $object->idpType = $data['idpType'];
        }
        elseif (\array_key_exists('idpType', $data)) {
            $object->idpType = null;
        }
        if (\array_key_exists('inviteLink', $data) && $data['inviteLink'] !== null) {
            $object->inviteLink = $data['inviteLink'];
        }
        elseif (\array_key_exists('inviteLink', $data)) {
            $object->inviteLink = null;
        }
        if (\array_key_exists('isAnchorUser', $data) && $data['isAnchorUser'] !== null) {
            $object->isAnchorUser = $data['isAnchorUser'];
        }
        elseif (\array_key_exists('isAnchorUser', $data)) {
            $object->isAnchorUser = null;
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
        }
        if (\array_key_exists('passwordChangeRequired', $data) && $data['passwordChangeRequired'] !== null) {
            $object->passwordChangeRequired = $data['passwordChangeRequired'];
        }
        elseif (\array_key_exists('passwordChangeRequired', $data)) {
            $object->passwordChangeRequired = null;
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
        if (\array_key_exists('serviceAccountId', $data) && $data['serviceAccountId'] !== null) {
            $object->serviceAccountId = $data['serviceAccountId'];
        }
        elseif (\array_key_exists('serviceAccountId', $data)) {
            $object->serviceAccountId = null;
        }
        if (\array_key_exists('sharedAccount', $data) && $data['sharedAccount'] !== null) {
            $object->sharedAccount = $data['sharedAccount'];
        }
        elseif (\array_key_exists('sharedAccount', $data)) {
            $object->sharedAccount = null;
        }
        if (\array_key_exists('synthetic', $data) && $data['synthetic'] !== null) {
            $object->synthetic = $data['synthetic'];
        }
        elseif (\array_key_exists('synthetic', $data)) {
            $object->synthetic = null;
        }
        if (\array_key_exists('twoFactorMethods', $data) && $data['twoFactorMethods'] !== null) {
            $values_2 = [];
            foreach ($data['twoFactorMethods'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->twoFactorMethods = $values_2;
        }
        elseif (\array_key_exists('twoFactorMethods', $data)) {
            $object->twoFactorMethods = null;
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $object->type = $data['type'];
        }
        elseif (\array_key_exists('type', $data)) {
            $object->type = null;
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
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->createdAt ?? null)) {
            $dataArray['createdAt'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('developerCredentialUpdatedAt', get_object_vars($data)) && null !== ($data->developerCredentialUpdatedAt ?? null)) {
            $dataArray['developerCredentialUpdatedAt'] = $data->developerCredentialUpdatedAt->format('000000' === $data->developerCredentialUpdatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('email', get_object_vars($data)) && null !== ($data->email ?? null)) {
            $dataArray['email'] = $data->email;
        }
        if (array_key_exists('generatedPassword', get_object_vars($data)) && null !== ($data->generatedPassword ?? null)) {
            $dataArray['generatedPassword'] = $data->generatedPassword;
        }
        if (null !== ($data->grantedClientIds ?? null)) {
            $values = [];
            foreach ($data->grantedClientIds as $value) {
                $values[] = $value;
            }
            $dataArray['grantedClientIds'] = $values;
        }
        if (null !== ($data->hasDeveloperCredential ?? null)) {
            $dataArray['hasDeveloperCredential'] = $data->hasDeveloperCredential;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('idpType', get_object_vars($data)) && null !== ($data->idpType ?? null)) {
            $dataArray['idpType'] = $data->idpType;
        }
        if (array_key_exists('inviteLink', get_object_vars($data)) && null !== ($data->inviteLink ?? null)) {
            $dataArray['inviteLink'] = $data->inviteLink;
        }
        if (null !== ($data->isAnchorUser ?? null)) {
            $dataArray['isAnchorUser'] = $data->isAnchorUser;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('passwordChangeRequired', get_object_vars($data)) && null !== ($data->passwordChangeRequired ?? null)) {
            $dataArray['passwordChangeRequired'] = $data->passwordChangeRequired;
        }
        if (null !== ($data->roles ?? null)) {
            $values_1 = [];
            foreach ($data->roles as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['roles'] = $values_1;
        }
        if (null !== ($data->scope ?? null)) {
            $dataArray['scope'] = $data->scope;
        }
        if (array_key_exists('serviceAccountId', get_object_vars($data)) && null !== ($data->serviceAccountId ?? null)) {
            $dataArray['serviceAccountId'] = $data->serviceAccountId;
        }
        if (null !== ($data->sharedAccount ?? null)) {
            $dataArray['sharedAccount'] = $data->sharedAccount;
        }
        if (null !== ($data->synthetic ?? null)) {
            $dataArray['synthetic'] = $data->synthetic;
        }
        if (array_key_exists('twoFactorMethods', get_object_vars($data)) && null !== ($data->twoFactorMethods ?? null)) {
            $values_2 = [];
            foreach ($data->twoFactorMethods as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['twoFactorMethods'] = $values_2;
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
        return [\Logres\Generated\Model\PrincipalResponse::class => false];
    }
}