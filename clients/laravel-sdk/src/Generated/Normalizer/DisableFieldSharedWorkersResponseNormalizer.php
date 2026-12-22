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
class DisableFieldSharedWorkersResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\DisableFieldSharedWorkersResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\DisableFieldSharedWorkersResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\DisableFieldSharedWorkersResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\DisableFieldSharedWorkersResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('appCode', $data) && $data['appCode'] !== null) {
            $object->appCode = $data['appCode'];
        }
        elseif (\array_key_exists('appCode', $data)) {
            $object->appCode = null;
        }
        if (\array_key_exists('applicationId', $data) && $data['applicationId'] !== null) {
            $object->applicationId = $data['applicationId'];
        }
        elseif (\array_key_exists('applicationId', $data)) {
            $object->applicationId = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('revokedSessions', $data) && $data['revokedSessions'] !== null) {
            $object->revokedSessions = $data['revokedSessions'];
        }
        elseif (\array_key_exists('revokedSessions', $data)) {
            $object->revokedSessions = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->appCode ?? null)) {
            $dataArray['appCode'] = $data->appCode;
        }
        if (null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->revokedSessions ?? null)) {
            $dataArray['revokedSessions'] = $data->revokedSessions;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\DisableFieldSharedWorkersResponse::class => false];
    }
}