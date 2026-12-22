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
class SyncPushKeyRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\SyncPushKeyRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\SyncPushKeyRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\SyncPushKeyRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\SyncPushKeyRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('alg', $data) && $data['alg'] !== null) {
            $object->alg = $data['alg'];
        }
        elseif (\array_key_exists('alg', $data)) {
            $object->alg = null;
        }
        if (\array_key_exists('crv', $data) && $data['crv'] !== null) {
            $object->crv = $data['crv'];
        }
        elseif (\array_key_exists('crv', $data)) {
            $object->crv = null;
        }
        if (\array_key_exists('kid', $data) && $data['kid'] !== null) {
            $object->kid = $data['kid'];
        }
        elseif (\array_key_exists('kid', $data)) {
            $object->kid = null;
        }
        if (\array_key_exists('kty', $data) && $data['kty'] !== null) {
            $object->kty = $data['kty'];
        }
        elseif (\array_key_exists('kty', $data)) {
            $object->kty = null;
        }
        if (\array_key_exists('use', $data) && $data['use'] !== null) {
            $object->use = $data['use'];
        }
        elseif (\array_key_exists('use', $data)) {
            $object->use = null;
        }
        if (\array_key_exists('x', $data) && $data['x'] !== null) {
            $object->x = $data['x'];
        }
        elseif (\array_key_exists('x', $data)) {
            $object->x = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('alg', get_object_vars($data)) && null !== ($data->alg ?? null)) {
            $dataArray['alg'] = $data->alg;
        }
        if (null !== ($data->crv ?? null)) {
            $dataArray['crv'] = $data->crv;
        }
        if (null !== ($data->kid ?? null)) {
            $dataArray['kid'] = $data->kid;
        }
        if (null !== ($data->kty ?? null)) {
            $dataArray['kty'] = $data->kty;
        }
        if (array_key_exists('use', get_object_vars($data)) && null !== ($data->use ?? null)) {
            $dataArray['use'] = $data->use;
        }
        if (null !== ($data->x ?? null)) {
            $dataArray['x'] = $data->x;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\SyncPushKeyRequest::class => false];
    }
}