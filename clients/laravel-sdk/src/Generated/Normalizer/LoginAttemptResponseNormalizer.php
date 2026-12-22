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
class LoginAttemptResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\LoginAttemptResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\LoginAttemptResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\LoginAttemptResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\LoginAttemptResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('attemptType', $data) && $data['attemptType'] !== null) {
            $object->attemptType = $data['attemptType'];
        }
        elseif (\array_key_exists('attemptType', $data)) {
            $object->attemptType = null;
        }
        if (\array_key_exists('attemptedAt', $data) && $data['attemptedAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['attemptedAt']);
            if (false === $date) {
                if (is_string($data['attemptedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['attemptedAt'])) {
                    try {
                        $date = new \DateTime($data['attemptedAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['attemptedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['attemptedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->attemptedAt = $date;
        }
        elseif (\array_key_exists('attemptedAt', $data)) {
            $object->attemptedAt = null;
        }
        if (\array_key_exists('failureReason', $data) && $data['failureReason'] !== null) {
            $object->failureReason = $data['failureReason'];
        }
        elseif (\array_key_exists('failureReason', $data)) {
            $object->failureReason = null;
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
        }
        if (\array_key_exists('identifier', $data) && $data['identifier'] !== null) {
            $object->identifier = $data['identifier'];
        }
        elseif (\array_key_exists('identifier', $data)) {
            $object->identifier = null;
        }
        if (\array_key_exists('idpClaims', $data) && $data['idpClaims'] !== null) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data['idpClaims'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->idpClaims = $values;
        }
        elseif (\array_key_exists('idpClaims', $data)) {
            $object->idpClaims = null;
        }
        if (\array_key_exists('ipAddress', $data) && $data['ipAddress'] !== null) {
            $object->ipAddress = $data['ipAddress'];
        }
        elseif (\array_key_exists('ipAddress', $data)) {
            $object->ipAddress = null;
        }
        if (\array_key_exists('oauthClientId', $data) && $data['oauthClientId'] !== null) {
            $object->oauthClientId = $data['oauthClientId'];
        }
        elseif (\array_key_exists('oauthClientId', $data)) {
            $object->oauthClientId = null;
        }
        if (\array_key_exists('outcome', $data) && $data['outcome'] !== null) {
            $object->outcome = $data['outcome'];
        }
        elseif (\array_key_exists('outcome', $data)) {
            $object->outcome = null;
        }
        if (\array_key_exists('principalId', $data) && $data['principalId'] !== null) {
            $object->principalId = $data['principalId'];
        }
        elseif (\array_key_exists('principalId', $data)) {
            $object->principalId = null;
        }
        if (\array_key_exists('redirectUri', $data) && $data['redirectUri'] !== null) {
            $object->redirectUri = $data['redirectUri'];
        }
        elseif (\array_key_exists('redirectUri', $data)) {
            $object->redirectUri = null;
        }
        if (\array_key_exists('requestedIdentifier', $data) && $data['requestedIdentifier'] !== null) {
            $object->requestedIdentifier = $data['requestedIdentifier'];
        }
        elseif (\array_key_exists('requestedIdentifier', $data)) {
            $object->requestedIdentifier = null;
        }
        if (\array_key_exists('userAgent', $data) && $data['userAgent'] !== null) {
            $object->userAgent = $data['userAgent'];
        }
        elseif (\array_key_exists('userAgent', $data)) {
            $object->userAgent = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->attemptType ?? null)) {
            $dataArray['attemptType'] = $data->attemptType;
        }
        if (null !== ($data->attemptedAt ?? null)) {
            $dataArray['attemptedAt'] = $data->attemptedAt->format('000000' === $data->attemptedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('failureReason', get_object_vars($data))) {
            if (null !== $data->failureReason) {
                $dataArray['failureReason'] = $data->failureReason;
            } else {
                $dataArray['failureReason'] = null;
            }
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (null !== ($data->identifier ?? null)) {
            $dataArray['identifier'] = $data->identifier;
        }
        if (array_key_exists('idpClaims', get_object_vars($data)) && null !== ($data->idpClaims ?? null)) {
            $values = new \Logres\Generated\Runtime\JsonObject();
            foreach ($data->idpClaims as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['idpClaims'] = $values;
        }
        if (array_key_exists('ipAddress', get_object_vars($data))) {
            if (null !== $data->ipAddress) {
                $dataArray['ipAddress'] = $data->ipAddress;
            } else {
                $dataArray['ipAddress'] = null;
            }
        }
        if (array_key_exists('oauthClientId', get_object_vars($data)) && null !== ($data->oauthClientId ?? null)) {
            $dataArray['oauthClientId'] = $data->oauthClientId;
        }
        if (null !== ($data->outcome ?? null)) {
            $dataArray['outcome'] = $data->outcome;
        }
        if (array_key_exists('principalId', get_object_vars($data))) {
            if (null !== $data->principalId) {
                $dataArray['principalId'] = $data->principalId;
            } else {
                $dataArray['principalId'] = null;
            }
        }
        if (array_key_exists('redirectUri', get_object_vars($data)) && null !== ($data->redirectUri ?? null)) {
            $dataArray['redirectUri'] = $data->redirectUri;
        }
        if (array_key_exists('requestedIdentifier', get_object_vars($data)) && null !== ($data->requestedIdentifier ?? null)) {
            $dataArray['requestedIdentifier'] = $data->requestedIdentifier;
        }
        if (array_key_exists('userAgent', get_object_vars($data))) {
            if (null !== $data->userAgent) {
                $dataArray['userAgent'] = $data->userAgent;
            } else {
                $dataArray['userAgent'] = null;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\LoginAttemptResponse::class => false];
    }
}