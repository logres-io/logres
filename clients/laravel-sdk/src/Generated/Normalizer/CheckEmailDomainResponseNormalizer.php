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
class CheckEmailDomainResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CheckEmailDomainResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CheckEmailDomainResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CheckEmailDomainResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CheckEmailDomainResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('emailExists', $data) && \is_int($data['emailExists'])) {
            $data['emailExists'] = (bool) $data['emailExists'];
        }
        if (\array_key_exists('hasIdpConfig', $data) && \is_int($data['hasIdpConfig'])) {
            $data['hasIdpConfig'] = (bool) $data['hasIdpConfig'];
        }
        if (\array_key_exists('isAnchorDomain', $data) && \is_int($data['isAnchorDomain'])) {
            $data['isAnchorDomain'] = (bool) $data['isAnchorDomain'];
        }
        if (\array_key_exists('requiresClientId', $data) && \is_int($data['requiresClientId'])) {
            $data['requiresClientId'] = (bool) $data['requiresClientId'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('allowedClientIds', $data) && $data['allowedClientIds'] !== null) {
            $values = [];
            foreach ($data['allowedClientIds'] as $value) {
                $values[] = $value;
            }
            $object->allowedClientIds = $values;
        }
        elseif (\array_key_exists('allowedClientIds', $data)) {
            $object->allowedClientIds = null;
        }
        if (\array_key_exists('authMethod', $data) && $data['authMethod'] !== null) {
            $object->authMethod = $data['authMethod'];
        }
        elseif (\array_key_exists('authMethod', $data)) {
            $object->authMethod = null;
        }
        if (\array_key_exists('authProvider', $data) && $data['authProvider'] !== null) {
            $object->authProvider = $data['authProvider'];
        }
        elseif (\array_key_exists('authProvider', $data)) {
            $object->authProvider = null;
        }
        if (\array_key_exists('derivedScope', $data) && $data['derivedScope'] !== null) {
            $object->derivedScope = $data['derivedScope'];
        }
        elseif (\array_key_exists('derivedScope', $data)) {
            $object->derivedScope = null;
        }
        if (\array_key_exists('domain', $data) && $data['domain'] !== null) {
            $object->domain = $data['domain'];
        }
        elseif (\array_key_exists('domain', $data)) {
            $object->domain = null;
        }
        if (\array_key_exists('emailExists', $data) && $data['emailExists'] !== null) {
            $object->emailExists = $data['emailExists'];
        }
        elseif (\array_key_exists('emailExists', $data)) {
            $object->emailExists = null;
        }
        if (\array_key_exists('hasIdpConfig', $data) && $data['hasIdpConfig'] !== null) {
            $object->hasIdpConfig = $data['hasIdpConfig'];
        }
        elseif (\array_key_exists('hasIdpConfig', $data)) {
            $object->hasIdpConfig = null;
        }
        if (\array_key_exists('idpIssuer', $data) && $data['idpIssuer'] !== null) {
            $object->idpIssuer = $data['idpIssuer'];
        }
        elseif (\array_key_exists('idpIssuer', $data)) {
            $object->idpIssuer = null;
        }
        if (\array_key_exists('info', $data) && $data['info'] !== null) {
            $object->info = $data['info'];
        }
        elseif (\array_key_exists('info', $data)) {
            $object->info = null;
        }
        if (\array_key_exists('isAnchorDomain', $data) && $data['isAnchorDomain'] !== null) {
            $object->isAnchorDomain = $data['isAnchorDomain'];
        }
        elseif (\array_key_exists('isAnchorDomain', $data)) {
            $object->isAnchorDomain = null;
        }
        if (\array_key_exists('loginUrl', $data) && $data['loginUrl'] !== null) {
            $object->loginUrl = $data['loginUrl'];
        }
        elseif (\array_key_exists('loginUrl', $data)) {
            $object->loginUrl = null;
        }
        if (\array_key_exists('requiresClientId', $data) && $data['requiresClientId'] !== null) {
            $object->requiresClientId = $data['requiresClientId'];
        }
        elseif (\array_key_exists('requiresClientId', $data)) {
            $object->requiresClientId = null;
        }
        if (\array_key_exists('warning', $data) && $data['warning'] !== null) {
            $object->warning = $data['warning'];
        }
        elseif (\array_key_exists('warning', $data)) {
            $object->warning = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->allowedClientIds ?? null)) {
            $values = [];
            foreach ($data->allowedClientIds as $value) {
                $values[] = $value;
            }
            $dataArray['allowedClientIds'] = $values;
        }
        if (null !== ($data->authMethod ?? null)) {
            $dataArray['authMethod'] = $data->authMethod;
        }
        if (null !== ($data->authProvider ?? null)) {
            $dataArray['authProvider'] = $data->authProvider;
        }
        if (null !== ($data->derivedScope ?? null)) {
            $dataArray['derivedScope'] = $data->derivedScope;
        }
        if (null !== ($data->domain ?? null)) {
            $dataArray['domain'] = $data->domain;
        }
        if (null !== ($data->emailExists ?? null)) {
            $dataArray['emailExists'] = $data->emailExists;
        }
        if (null !== ($data->hasIdpConfig ?? null)) {
            $dataArray['hasIdpConfig'] = $data->hasIdpConfig;
        }
        if (array_key_exists('idpIssuer', get_object_vars($data)) && null !== ($data->idpIssuer ?? null)) {
            $dataArray['idpIssuer'] = $data->idpIssuer;
        }
        if (array_key_exists('info', get_object_vars($data))) {
            if (null !== $data->info) {
                $dataArray['info'] = $data->info;
            } else {
                $dataArray['info'] = null;
            }
        }
        if (null !== ($data->isAnchorDomain ?? null)) {
            $dataArray['isAnchorDomain'] = $data->isAnchorDomain;
        }
        if (array_key_exists('loginUrl', get_object_vars($data)) && null !== ($data->loginUrl ?? null)) {
            $dataArray['loginUrl'] = $data->loginUrl;
        }
        if (null !== ($data->requiresClientId ?? null)) {
            $dataArray['requiresClientId'] = $data->requiresClientId;
        }
        if (array_key_exists('warning', get_object_vars($data))) {
            if (null !== $data->warning) {
                $dataArray['warning'] = $data->warning;
            } else {
                $dataArray['warning'] = null;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CheckEmailDomainResponse::class => false];
    }
}