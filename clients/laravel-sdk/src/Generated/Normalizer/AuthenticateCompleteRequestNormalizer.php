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
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\AuthenticateCompleteRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('credential', $data) && $data['credential'] !== null) {
            $object->credential = $data['credential'];
            unset($data['credential']);
        }
        elseif (\array_key_exists('credential', $data)) {
            $object->credential = null;
            unset($data['credential']);
        }
        if (\array_key_exists('oauthClientId', $data) && $data['oauthClientId'] !== null) {
            $object->oauthClientId = $data['oauthClientId'];
            unset($data['oauthClientId']);
        }
        elseif (\array_key_exists('oauthClientId', $data)) {
            $object->oauthClientId = null;
            unset($data['oauthClientId']);
        }
        if (\array_key_exists('redirectUri', $data) && $data['redirectUri'] !== null) {
            $object->redirectUri = $data['redirectUri'];
            unset($data['redirectUri']);
        }
        elseif (\array_key_exists('redirectUri', $data)) {
            $object->redirectUri = null;
            unset($data['redirectUri']);
        }
        if (\array_key_exists('stateId', $data) && $data['stateId'] !== null) {
            $object->stateId = $data['stateId'];
            unset($data['stateId']);
        }
        elseif (\array_key_exists('stateId', $data)) {
            $object->stateId = null;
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
        if (null !== ($data->credential ?? null)) {
            $dataArray['credential'] = $data->credential;
        }
        if (array_key_exists('oauthClientId', get_object_vars($data)) && null !== ($data->oauthClientId ?? null)) {
            $dataArray['oauthClientId'] = $data->oauthClientId;
        }
        if (array_key_exists('redirectUri', get_object_vars($data)) && null !== ($data->redirectUri ?? null)) {
            $dataArray['redirectUri'] = $data->redirectUri;
        }
        if (null !== ($data->stateId ?? null)) {
            $dataArray['stateId'] = $data->stateId;
        }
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