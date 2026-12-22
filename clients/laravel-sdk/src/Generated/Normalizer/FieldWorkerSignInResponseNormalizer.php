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
class FieldWorkerSignInResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldWorkerSignInResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldWorkerSignInResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldWorkerSignInResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldWorkerSignInResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('actorId', $data) && $data['actorId'] !== null) {
            $object->actorId = $data['actorId'];
        }
        elseif (\array_key_exists('actorId', $data)) {
            $object->actorId = null;
        }
        if (\array_key_exists('appCode', $data) && $data['appCode'] !== null) {
            $object->appCode = $data['appCode'];
        }
        elseif (\array_key_exists('appCode', $data)) {
            $object->appCode = null;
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
        if (\array_key_exists('authMethod', $data) && $data['authMethod'] !== null) {
            $object->authMethod = $data['authMethod'];
        }
        elseif (\array_key_exists('authMethod', $data)) {
            $object->authMethod = null;
        }
        if (\array_key_exists('deviceId', $data) && $data['deviceId'] !== null) {
            $object->deviceId = $data['deviceId'];
        }
        elseif (\array_key_exists('deviceId', $data)) {
            $object->deviceId = null;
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
        if (\array_key_exists('ipAddress', $data) && $data['ipAddress'] !== null) {
            $object->ipAddress = $data['ipAddress'];
        }
        elseif (\array_key_exists('ipAddress', $data)) {
            $object->ipAddress = null;
        }
        if (\array_key_exists('outcome', $data) && $data['outcome'] !== null) {
            $object->outcome = $data['outcome'];
        }
        elseif (\array_key_exists('outcome', $data)) {
            $object->outcome = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('actorId', get_object_vars($data)) && null !== ($data->actorId ?? null)) {
            $dataArray['actorId'] = $data->actorId;
        }
        if (array_key_exists('appCode', get_object_vars($data)) && null !== ($data->appCode ?? null)) {
            $dataArray['appCode'] = $data->appCode;
        }
        if (null !== ($data->attemptedAt ?? null)) {
            $dataArray['attemptedAt'] = $data->attemptedAt->format('000000' === $data->attemptedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->authMethod ?? null)) {
            $dataArray['authMethod'] = $data->authMethod;
        }
        if (array_key_exists('deviceId', get_object_vars($data)) && null !== ($data->deviceId ?? null)) {
            $dataArray['deviceId'] = $data->deviceId;
        }
        if (array_key_exists('failureReason', get_object_vars($data)) && null !== ($data->failureReason ?? null)) {
            $dataArray['failureReason'] = $data->failureReason;
        }
        if (null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('ipAddress', get_object_vars($data)) && null !== ($data->ipAddress ?? null)) {
            $dataArray['ipAddress'] = $data->ipAddress;
        }
        if (null !== ($data->outcome ?? null)) {
            $dataArray['outcome'] = $data->outcome;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldWorkerSignInResponse::class => false];
    }
}