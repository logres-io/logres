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
class CreateServiceAccountResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\CreateServiceAccountResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\CreateServiceAccountResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\CreateServiceAccountResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\CreateServiceAccountResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('oauth', $data) && $data['oauth'] !== null) {
            $object->oauth = $this->denormalizer->denormalize($data['oauth'], \Logres\Generated\Model\ServiceAccountOAuthSecrets::class, 'json', $context);
        }
        elseif (\array_key_exists('oauth', $data)) {
            $object->oauth = null;
        }
        if (\array_key_exists('principalId', $data) && $data['principalId'] !== null) {
            $object->principalId = $data['principalId'];
        }
        elseif (\array_key_exists('principalId', $data)) {
            $object->principalId = null;
        }
        if (\array_key_exists('serviceAccount', $data) && $data['serviceAccount'] !== null) {
            $object->serviceAccount = $this->denormalizer->denormalize($data['serviceAccount'], \Logres\Generated\Model\ServiceAccountResponse::class, 'json', $context);
        }
        elseif (\array_key_exists('serviceAccount', $data)) {
            $object->serviceAccount = null;
        }
        if (\array_key_exists('webhook', $data) && $data['webhook'] !== null) {
            $object->webhook = $this->denormalizer->denormalize($data['webhook'], \Logres\Generated\Model\ServiceAccountWebhookSecrets::class, 'json', $context);
        }
        elseif (\array_key_exists('webhook', $data)) {
            $object->webhook = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->oauth ?? null)) {
            $normalized = $this->normalizer->normalize($data->oauth, 'json', $context);
            $dataArray['oauth'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->principalId ?? null)) {
            $dataArray['principalId'] = $data->principalId;
        }
        if (null !== ($data->serviceAccount ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->serviceAccount, 'json', $context);
            $dataArray['serviceAccount'] = \is_iterable($normalized_1) ? new \Logres\Generated\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (null !== ($data->webhook ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->webhook, 'json', $context);
            $dataArray['webhook'] = \is_iterable($normalized_2) ? new \Logres\Generated\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\CreateServiceAccountResponse::class => false];
    }
}