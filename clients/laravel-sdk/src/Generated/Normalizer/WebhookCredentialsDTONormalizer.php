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
class WebhookCredentialsDTONormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\WebhookCredentialsDTO::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\WebhookCredentialsDTO::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\WebhookCredentialsDTO();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\WebhookCredentialsDTO::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('authType', $data) && $data['authType'] !== null) {
            $object->authType = $data['authType'];
        }
        elseif (\array_key_exists('authType', $data)) {
            $object->authType = null;
        }
        if (\array_key_exists('headerName', $data) && $data['headerName'] !== null) {
            $object->headerName = $data['headerName'];
        }
        elseif (\array_key_exists('headerName', $data)) {
            $object->headerName = null;
        }
        if (\array_key_exists('password', $data) && $data['password'] !== null) {
            $object->password = $data['password'];
        }
        elseif (\array_key_exists('password', $data)) {
            $object->password = null;
        }
        if (\array_key_exists('signatureHeader', $data) && $data['signatureHeader'] !== null) {
            $object->signatureHeader = $data['signatureHeader'];
        }
        elseif (\array_key_exists('signatureHeader', $data)) {
            $object->signatureHeader = null;
        }
        if (\array_key_exists('signingAlgorithm', $data) && $data['signingAlgorithm'] !== null) {
            $object->signingAlgorithm = $data['signingAlgorithm'];
        }
        elseif (\array_key_exists('signingAlgorithm', $data)) {
            $object->signingAlgorithm = null;
        }
        if (\array_key_exists('signingSecret', $data) && $data['signingSecret'] !== null) {
            $object->signingSecret = $data['signingSecret'];
        }
        elseif (\array_key_exists('signingSecret', $data)) {
            $object->signingSecret = null;
        }
        if (\array_key_exists('token', $data) && $data['token'] !== null) {
            $object->token = $data['token'];
        }
        elseif (\array_key_exists('token', $data)) {
            $object->token = null;
        }
        if (\array_key_exists('username', $data) && $data['username'] !== null) {
            $object->username = $data['username'];
        }
        elseif (\array_key_exists('username', $data)) {
            $object->username = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->authType ?? null)) {
            $dataArray['authType'] = $data->authType;
        }
        if (array_key_exists('headerName', get_object_vars($data)) && null !== ($data->headerName ?? null)) {
            $dataArray['headerName'] = $data->headerName;
        }
        if (array_key_exists('password', get_object_vars($data)) && null !== ($data->password ?? null)) {
            $dataArray['password'] = $data->password;
        }
        if (array_key_exists('signatureHeader', get_object_vars($data)) && null !== ($data->signatureHeader ?? null)) {
            $dataArray['signatureHeader'] = $data->signatureHeader;
        }
        if (array_key_exists('signingAlgorithm', get_object_vars($data)) && null !== ($data->signingAlgorithm ?? null)) {
            $dataArray['signingAlgorithm'] = $data->signingAlgorithm;
        }
        if (array_key_exists('signingSecret', get_object_vars($data)) && null !== ($data->signingSecret ?? null)) {
            $dataArray['signingSecret'] = $data->signingSecret;
        }
        if (array_key_exists('token', get_object_vars($data)) && null !== ($data->token ?? null)) {
            $dataArray['token'] = $data->token;
        }
        if (array_key_exists('username', get_object_vars($data)) && null !== ($data->username ?? null)) {
            $dataArray['username'] = $data->username;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\WebhookCredentialsDTO::class => false];
    }
}