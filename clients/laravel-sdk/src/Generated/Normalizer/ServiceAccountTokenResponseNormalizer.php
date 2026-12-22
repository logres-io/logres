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
class ServiceAccountTokenResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ServiceAccountTokenResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ServiceAccountTokenResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ServiceAccountTokenResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\ServiceAccountTokenResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('accessToken', $data) && $data['accessToken'] !== null) {
            $object->accessToken = $data['accessToken'];
        }
        elseif (\array_key_exists('accessToken', $data)) {
            $object->accessToken = null;
        }
        if (\array_key_exists('expiresIn', $data) && $data['expiresIn'] !== null) {
            $object->expiresIn = $data['expiresIn'];
        }
        elseif (\array_key_exists('expiresIn', $data)) {
            $object->expiresIn = null;
        }
        if (\array_key_exists('scope', $data) && $data['scope'] !== null) {
            $object->scope = $data['scope'];
        }
        elseif (\array_key_exists('scope', $data)) {
            $object->scope = null;
        }
        if (\array_key_exists('tokenType', $data) && $data['tokenType'] !== null) {
            $object->tokenType = $data['tokenType'];
        }
        elseif (\array_key_exists('tokenType', $data)) {
            $object->tokenType = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->accessToken ?? null)) {
            $dataArray['accessToken'] = $data->accessToken;
        }
        if (null !== ($data->expiresIn ?? null)) {
            $dataArray['expiresIn'] = $data->expiresIn;
        }
        if (array_key_exists('scope', get_object_vars($data)) && null !== ($data->scope ?? null)) {
            $dataArray['scope'] = $data->scope;
        }
        if (null !== ($data->tokenType ?? null)) {
            $dataArray['tokenType'] = $data->tokenType;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ServiceAccountTokenResponse::class => false];
    }
}