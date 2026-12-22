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
class EnsureFieldWorkerRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\EnsureFieldWorkerRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\EnsureFieldWorkerRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\EnsureFieldWorkerRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\EnsureFieldWorkerRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('canImpersonate', $data) && \is_int($data['canImpersonate'])) {
            $data['canImpersonate'] = (bool) $data['canImpersonate'];
        }
        if (\array_key_exists('isShared', $data) && \is_int($data['isShared'])) {
            $data['isShared'] = (bool) $data['isShared'];
        }
        if (\array_key_exists('isTest', $data) && \is_int($data['isTest'])) {
            $data['isTest'] = (bool) $data['isTest'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
            unset($data['$schema']);
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
            unset($data['$schema']);
        }
        if (\array_key_exists('appCodes', $data) && $data['appCodes'] !== null) {
            $values = [];
            foreach ($data['appCodes'] as $value) {
                $values[] = $value;
            }
            $object->appCodes = $values;
            unset($data['appCodes']);
        }
        elseif (\array_key_exists('appCodes', $data)) {
            $object->appCodes = null;
            unset($data['appCodes']);
        }
        if (\array_key_exists('canImpersonate', $data) && $data['canImpersonate'] !== null) {
            $object->canImpersonate = $data['canImpersonate'];
            unset($data['canImpersonate']);
        }
        elseif (\array_key_exists('canImpersonate', $data)) {
            $object->canImpersonate = null;
            unset($data['canImpersonate']);
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
            unset($data['clientId']);
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
            unset($data['clientId']);
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->email = $data['email'];
            unset($data['email']);
        }
        elseif (\array_key_exists('email', $data)) {
            $object->email = null;
            unset($data['email']);
        }
        if (\array_key_exists('idempotencyKey', $data) && $data['idempotencyKey'] !== null) {
            $object->idempotencyKey = $data['idempotencyKey'];
            unset($data['idempotencyKey']);
        }
        elseif (\array_key_exists('idempotencyKey', $data)) {
            $object->idempotencyKey = null;
            unset($data['idempotencyKey']);
        }
        if (\array_key_exists('isShared', $data) && $data['isShared'] !== null) {
            $object->isShared = $data['isShared'];
            unset($data['isShared']);
        }
        elseif (\array_key_exists('isShared', $data)) {
            $object->isShared = null;
            unset($data['isShared']);
        }
        if (\array_key_exists('isTest', $data) && $data['isTest'] !== null) {
            $object->isTest = $data['isTest'];
            unset($data['isTest']);
        }
        elseif (\array_key_exists('isTest', $data)) {
            $object->isTest = null;
            unset($data['isTest']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('phone', $data) && $data['phone'] !== null) {
            $object->phone = $data['phone'];
            unset($data['phone']);
        }
        elseif (\array_key_exists('phone', $data)) {
            $object->phone = null;
            unset($data['phone']);
        }
        if (\array_key_exists('pin', $data) && $data['pin'] !== null) {
            $object->pin = $data['pin'];
            unset($data['pin']);
        }
        elseif (\array_key_exists('pin', $data)) {
            $object->pin = null;
            unset($data['pin']);
        }
        if (\array_key_exists('workerCode', $data) && $data['workerCode'] !== null) {
            $object->workerCode = $data['workerCode'];
            unset($data['workerCode']);
        }
        elseif (\array_key_exists('workerCode', $data)) {
            $object->workerCode = null;
            unset($data['workerCode']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('appCodes', get_object_vars($data)) && null !== ($data->appCodes ?? null)) {
            $values = [];
            foreach ($data->appCodes as $value) {
                $values[] = $value;
            }
            $dataArray['appCodes'] = $values;
        }
        if (array_key_exists('canImpersonate', get_object_vars($data)) && null !== ($data->canImpersonate ?? null)) {
            $dataArray['canImpersonate'] = $data->canImpersonate;
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('email', get_object_vars($data)) && null !== ($data->email ?? null)) {
            $dataArray['email'] = $data->email;
        }
        if (array_key_exists('idempotencyKey', get_object_vars($data)) && null !== ($data->idempotencyKey ?? null)) {
            $dataArray['idempotencyKey'] = $data->idempotencyKey;
        }
        if (array_key_exists('isShared', get_object_vars($data)) && null !== ($data->isShared ?? null)) {
            $dataArray['isShared'] = $data->isShared;
        }
        if (array_key_exists('isTest', get_object_vars($data)) && null !== ($data->isTest ?? null)) {
            $dataArray['isTest'] = $data->isTest;
        }
        if (null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('phone', get_object_vars($data)) && null !== ($data->phone ?? null)) {
            $dataArray['phone'] = $data->phone;
        }
        if (array_key_exists('pin', get_object_vars($data)) && null !== ($data->pin ?? null)) {
            $dataArray['pin'] = $data->pin;
        }
        if (array_key_exists('workerCode', get_object_vars($data)) && null !== ($data->workerCode ?? null)) {
            $dataArray['workerCode'] = $data->workerCode;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\EnsureFieldWorkerRequest::class => false];
    }
}