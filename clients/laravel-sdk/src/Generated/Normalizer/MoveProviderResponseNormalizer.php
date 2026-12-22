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
class MoveProviderResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\MoveProviderResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\MoveProviderResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\MoveProviderResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\MoveProviderResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('emailDomain', $data) && $data['emailDomain'] !== null) {
            $object->emailDomain = $data['emailDomain'];
        }
        elseif (\array_key_exists('emailDomain', $data)) {
            $object->emailDomain = null;
        }
        if (\array_key_exists('fromIdentityProviderId', $data) && $data['fromIdentityProviderId'] !== null) {
            $object->fromIdentityProviderId = $data['fromIdentityProviderId'];
        }
        elseif (\array_key_exists('fromIdentityProviderId', $data)) {
            $object->fromIdentityProviderId = null;
        }
        if (\array_key_exists('mappingId', $data) && $data['mappingId'] !== null) {
            $object->mappingId = $data['mappingId'];
        }
        elseif (\array_key_exists('mappingId', $data)) {
            $object->mappingId = null;
        }
        if (\array_key_exists('toIdentityProviderId', $data) && $data['toIdentityProviderId'] !== null) {
            $object->toIdentityProviderId = $data['toIdentityProviderId'];
        }
        elseif (\array_key_exists('toIdentityProviderId', $data)) {
            $object->toIdentityProviderId = null;
        }
        if (\array_key_exists('usersReset', $data) && $data['usersReset'] !== null) {
            $object->usersReset = $data['usersReset'];
        }
        elseif (\array_key_exists('usersReset', $data)) {
            $object->usersReset = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->emailDomain ?? null)) {
            $dataArray['emailDomain'] = $data->emailDomain;
        }
        if (null !== ($data->fromIdentityProviderId ?? null)) {
            $dataArray['fromIdentityProviderId'] = $data->fromIdentityProviderId;
        }
        if (null !== ($data->mappingId ?? null)) {
            $dataArray['mappingId'] = $data->mappingId;
        }
        if (null !== ($data->toIdentityProviderId ?? null)) {
            $dataArray['toIdentityProviderId'] = $data->toIdentityProviderId;
        }
        if (null !== ($data->usersReset ?? null)) {
            $dataArray['usersReset'] = $data->usersReset;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\MoveProviderResponse::class => false];
    }
}