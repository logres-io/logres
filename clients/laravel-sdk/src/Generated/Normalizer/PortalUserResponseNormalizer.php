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
class PortalUserResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\PortalUserResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\PortalUserResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\PortalUserResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\PortalUserResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('created', $data) && \is_int($data['created'])) {
            $data['created'] = (bool) $data['created'];
        }
        if (\array_key_exists('hasPassword', $data) && \is_int($data['hasPassword'])) {
            $data['hasPassword'] = (bool) $data['hasPassword'];
        }
        if (\array_key_exists('invited', $data) && \is_int($data['invited'])) {
            $data['invited'] = (bool) $data['invited'];
        }
        if (\array_key_exists('ssoManaged', $data) && \is_int($data['ssoManaged'])) {
            $data['ssoManaged'] = (bool) $data['ssoManaged'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('created', $data) && $data['created'] !== null) {
            $object->created = $data['created'];
        }
        elseif (\array_key_exists('created', $data)) {
            $object->created = null;
        }
        if (\array_key_exists('hasPassword', $data) && $data['hasPassword'] !== null) {
            $object->hasPassword = $data['hasPassword'];
        }
        elseif (\array_key_exists('hasPassword', $data)) {
            $object->hasPassword = null;
        }
        if (\array_key_exists('identityId', $data) && $data['identityId'] !== null) {
            $object->identityId = $data['identityId'];
        }
        elseif (\array_key_exists('identityId', $data)) {
            $object->identityId = null;
        }
        if (\array_key_exists('inviteUrl', $data) && $data['inviteUrl'] !== null) {
            $object->inviteUrl = $data['inviteUrl'];
        }
        elseif (\array_key_exists('inviteUrl', $data)) {
            $object->inviteUrl = null;
        }
        if (\array_key_exists('invited', $data) && $data['invited'] !== null) {
            $object->invited = $data['invited'];
        }
        elseif (\array_key_exists('invited', $data)) {
            $object->invited = null;
        }
        if (\array_key_exists('portalAppCode', $data) && $data['portalAppCode'] !== null) {
            $object->portalAppCode = $data['portalAppCode'];
        }
        elseif (\array_key_exists('portalAppCode', $data)) {
            $object->portalAppCode = null;
        }
        if (\array_key_exists('ssoManaged', $data) && $data['ssoManaged'] !== null) {
            $object->ssoManaged = $data['ssoManaged'];
        }
        elseif (\array_key_exists('ssoManaged', $data)) {
            $object->ssoManaged = null;
        }
        if (\array_key_exists('state', $data) && $data['state'] !== null) {
            $object->state = $data['state'];
        }
        elseif (\array_key_exists('state', $data)) {
            $object->state = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->created ?? null)) {
            $dataArray['created'] = $data->created;
        }
        if (null !== ($data->hasPassword ?? null)) {
            $dataArray['hasPassword'] = $data->hasPassword;
        }
        if (null !== ($data->identityId ?? null)) {
            $dataArray['identityId'] = $data->identityId;
        }
        if (array_key_exists('inviteUrl', get_object_vars($data)) && null !== ($data->inviteUrl ?? null)) {
            $dataArray['inviteUrl'] = $data->inviteUrl;
        }
        if (null !== ($data->invited ?? null)) {
            $dataArray['invited'] = $data->invited;
        }
        if (array_key_exists('portalAppCode', get_object_vars($data)) && null !== ($data->portalAppCode ?? null)) {
            $dataArray['portalAppCode'] = $data->portalAppCode;
        }
        if (array_key_exists('ssoManaged', get_object_vars($data)) && null !== ($data->ssoManaged ?? null)) {
            $dataArray['ssoManaged'] = $data->ssoManaged;
        }
        if (null !== ($data->state ?? null)) {
            $dataArray['state'] = $data->state;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\PortalUserResponse::class => false];
    }
}