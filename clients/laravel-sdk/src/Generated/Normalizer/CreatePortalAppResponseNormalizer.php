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
class CreatePortalAppResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreatePortalAppResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreatePortalAppResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreatePortalAppResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreatePortalAppResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('clientSecret', $data) && $data['clientSecret'] !== null) {
            $object->clientSecret = $data['clientSecret'];
        }
        elseif (\array_key_exists('clientSecret', $data)) {
            $object->clientSecret = null;
        }
        if (\array_key_exists('clientType', $data) && $data['clientType'] !== null) {
            $object->clientType = $data['clientType'];
        }
        elseif (\array_key_exists('clientType', $data)) {
            $object->clientType = null;
        }
        if (\array_key_exists('oauthClientId', $data) && $data['oauthClientId'] !== null) {
            $object->oauthClientId = $data['oauthClientId'];
        }
        elseif (\array_key_exists('oauthClientId', $data)) {
            $object->oauthClientId = null;
        }
        if (\array_key_exists('oauthClientRowId', $data) && $data['oauthClientRowId'] !== null) {
            $object->oauthClientRowId = $data['oauthClientRowId'];
        }
        elseif (\array_key_exists('oauthClientRowId', $data)) {
            $object->oauthClientRowId = null;
        }
        if (\array_key_exists('portalApp', $data) && $data['portalApp'] !== null) {
            $object->portalApp = $this->denormalizer->denormalize($data['portalApp'], \Logres\Generated\Model\PortalAppResponse::class, 'json', $context);
        }
        elseif (\array_key_exists('portalApp', $data)) {
            $object->portalApp = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('clientSecret', get_object_vars($data)) && null !== ($data->clientSecret ?? null)) {
            $dataArray['clientSecret'] = $data->clientSecret;
        }
        if (null !== ($data->clientType ?? null)) {
            $dataArray['clientType'] = $data->clientType;
        }
        if (null !== ($data->oauthClientId ?? null)) {
            $dataArray['oauthClientId'] = $data->oauthClientId;
        }
        if (null !== ($data->oauthClientRowId ?? null)) {
            $dataArray['oauthClientRowId'] = $data->oauthClientRowId;
        }
        if (null !== ($data->portalApp ?? null)) {
            $normalized = $this->normalizer->normalize($data->portalApp, 'json', $context);
            $dataArray['portalApp'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CreatePortalAppResponse::class => false];
    }
}