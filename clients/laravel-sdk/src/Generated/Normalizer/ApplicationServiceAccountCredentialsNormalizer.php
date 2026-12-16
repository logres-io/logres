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
class ApplicationServiceAccountCredentialsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\ApplicationServiceAccountCredentials::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\ApplicationServiceAccountCredentials::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\ApplicationServiceAccountCredentials();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->setName($data['name']);
        }
        elseif (\array_key_exists('name', $data) && $data['name'] === null) {
            $object->setName(null);
        }
        if (\array_key_exists('oauthClient', $data) && $data['oauthClient'] !== null) {
            $object->setOauthClient($this->denormalizer->denormalize($data['oauthClient'], \Logres\Generated\Model\ApplicationOAuthClientCredentials::class, 'json', $context));
        }
        elseif (\array_key_exists('oauthClient', $data) && $data['oauthClient'] === null) {
            $object->setOauthClient(null);
        }
        if (\array_key_exists('principalId', $data) && $data['principalId'] !== null) {
            $object->setPrincipalId($data['principalId']);
        }
        elseif (\array_key_exists('principalId', $data) && $data['principalId'] === null) {
            $object->setPrincipalId(null);
        }
        if (\array_key_exists('webhook', $data) && $data['webhook'] !== null) {
            $object->setWebhook($this->denormalizer->denormalize($data['webhook'], \Logres\Generated\Model\ServiceAccountWebhookSecrets::class, 'json', $context));
        }
        elseif (\array_key_exists('webhook', $data) && $data['webhook'] === null) {
            $object->setWebhook(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['name'] = $data->getName();
        $dataArray['oauthClient'] = $data->getOauthClient() === null ? null : new \Logres\Generated\Runtime\JsonObject($this->normalizer->normalize($data->getOauthClient(), 'json', $context));
        $dataArray['principalId'] = $data->getPrincipalId();
        if ($data->isInitialized('webhook') && null !== $data->getWebhook()) {
            $dataArray['webhook'] = $data->getWebhook() === null ? null : new \Logres\Generated\Runtime\JsonObject($this->normalizer->normalize($data->getWebhook(), 'json', $context));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\ApplicationServiceAccountCredentials::class => false];
    }
}