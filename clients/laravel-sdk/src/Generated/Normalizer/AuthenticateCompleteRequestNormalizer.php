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
class AuthenticateCompleteRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\AuthenticateCompleteRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\AuthenticateCompleteRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\AuthenticateCompleteRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->setDollarSchema($data['$schema']);
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data) && $data['$schema'] === null) {
            $object->setDollarSchema(null);
            unset($data['$schema']);
        }
        if (\array_key_exists('credential', $data) && $data['credential'] !== null) {
            $object->setCredential($data['credential']);
            unset($data['credential']);
        }
        elseif (\array_key_exists('credential', $data) && $data['credential'] === null) {
            $object->setCredential(null);
            unset($data['credential']);
        }
        if (\array_key_exists('oauthClientId', $data) && $data['oauthClientId'] !== null) {
            $object->setOauthClientId($data['oauthClientId']);
            unset($data['oauthClientId']);
        }
        elseif (\array_key_exists('oauthClientId', $data) && $data['oauthClientId'] === null) {
            $object->setOauthClientId(null);
            unset($data['oauthClientId']);
        }
        if (\array_key_exists('redirectUri', $data) && $data['redirectUri'] !== null) {
            $object->setRedirectUri($data['redirectUri']);
            unset($data['redirectUri']);
        }
        elseif (\array_key_exists('redirectUri', $data) && $data['redirectUri'] === null) {
            $object->setRedirectUri(null);
            unset($data['redirectUri']);
        }
        if (\array_key_exists('stateId', $data) && $data['stateId'] !== null) {
            $object->setStateId($data['stateId']);
            unset($data['stateId']);
        }
        elseif (\array_key_exists('stateId', $data) && $data['stateId'] === null) {
            $object->setStateId(null);
            unset($data['stateId']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['credential'] = $data->getCredential();
        if ($data->isInitialized('oauthClientId') && null !== $data->getOauthClientId()) {
            $dataArray['oauthClientId'] = $data->getOauthClientId();
        }
        if ($data->isInitialized('redirectUri') && null !== $data->getRedirectUri()) {
            $dataArray['redirectUri'] = $data->getRedirectUri();
        }
        $dataArray['stateId'] = $data->getStateId();
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\AuthenticateCompleteRequest::class => false];
    }
}