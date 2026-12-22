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
class FieldTokenIntrospectResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldTokenIntrospectResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldTokenIntrospectResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldTokenIntrospectResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldTokenIntrospectResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('active', $data) && \is_int($data['active'])) {
            $data['active'] = (bool) $data['active'];
        }
        if (\array_key_exists('shared', $data) && \is_int($data['shared'])) {
            $data['shared'] = (bool) $data['shared'];
        }
        if (\array_key_exists('test', $data) && \is_int($data['test'])) {
            $data['test'] = (bool) $data['test'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
        }
        if (\array_key_exists('act', $data) && $data['act'] !== null) {
            $object->act = $this->denormalizer->denormalize($data['act'], \Logres\Generated\Model\FieldTokenActor::class, 'json', $context);
        }
        elseif (\array_key_exists('act', $data)) {
            $object->act = null;
        }
        if (\array_key_exists('active', $data) && $data['active'] !== null) {
            $object->active = $data['active'];
        }
        elseif (\array_key_exists('active', $data)) {
            $object->active = null;
        }
        if (\array_key_exists('amr', $data) && $data['amr'] !== null) {
            $values = [];
            foreach ($data['amr'] as $value) {
                $values[] = $value;
            }
            $object->amr = $values;
        }
        elseif (\array_key_exists('amr', $data)) {
            $object->amr = null;
        }
        if (\array_key_exists('appCode', $data) && $data['appCode'] !== null) {
            $object->appCode = $data['appCode'];
        }
        elseif (\array_key_exists('appCode', $data)) {
            $object->appCode = null;
        }
        if (\array_key_exists('authTime', $data) && $data['authTime'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['authTime']);
            if (false === $date) {
                if (is_string($data['authTime']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['authTime'])) {
                    try {
                        $date = new \DateTime($data['authTime']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['authTime'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['authTime'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->authTime = $date;
        }
        elseif (\array_key_exists('authTime', $data)) {
            $object->authTime = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('deviceId', $data) && $data['deviceId'] !== null) {
            $object->deviceId = $data['deviceId'];
        }
        elseif (\array_key_exists('deviceId', $data)) {
            $object->deviceId = null;
        }
        if (\array_key_exists('exp', $data) && $data['exp'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['exp']);
            if (false === $date_1) {
                if (is_string($data['exp']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['exp'])) {
                    try {
                        $date_1 = new \DateTime($data['exp']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['exp'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['exp'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->exp = $date_1;
        }
        elseif (\array_key_exists('exp', $data)) {
            $object->exp = null;
        }
        if (\array_key_exists('linkedPrincipalId', $data) && $data['linkedPrincipalId'] !== null) {
            $object->linkedPrincipalId = $data['linkedPrincipalId'];
        }
        elseif (\array_key_exists('linkedPrincipalId', $data)) {
            $object->linkedPrincipalId = null;
        }
        if (\array_key_exists('shared', $data) && $data['shared'] !== null) {
            $object->shared = $data['shared'];
        }
        elseif (\array_key_exists('shared', $data)) {
            $object->shared = null;
        }
        if (\array_key_exists('sub', $data) && $data['sub'] !== null) {
            $object->sub = $data['sub'];
        }
        elseif (\array_key_exists('sub', $data)) {
            $object->sub = null;
        }
        if (\array_key_exists('test', $data) && $data['test'] !== null) {
            $object->test = $data['test'];
        }
        elseif (\array_key_exists('test', $data)) {
            $object->test = null;
        }
        if (\array_key_exists('workerCode', $data) && $data['workerCode'] !== null) {
            $object->workerCode = $data['workerCode'];
        }
        elseif (\array_key_exists('workerCode', $data)) {
            $object->workerCode = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('act', get_object_vars($data)) && null !== ($data->act ?? null)) {
            $normalized = $this->normalizer->normalize($data->act, 'json', $context);
            $dataArray['act'] = \is_iterable($normalized) ? new \Logres\Generated\Runtime\JsonObject($normalized) : $normalized;
        }
        if (null !== ($data->active ?? null)) {
            $dataArray['active'] = $data->active;
        }
        if (array_key_exists('amr', get_object_vars($data)) && null !== ($data->amr ?? null)) {
            $values = [];
            foreach ($data->amr as $value) {
                $values[] = $value;
            }
            $dataArray['amr'] = $values;
        }
        if (array_key_exists('appCode', get_object_vars($data)) && null !== ($data->appCode ?? null)) {
            $dataArray['appCode'] = $data->appCode;
        }
        if (array_key_exists('authTime', get_object_vars($data)) && null !== ($data->authTime ?? null)) {
            $dataArray['authTime'] = $data->authTime->format('000000' === $data->authTime->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('clientId', get_object_vars($data)) && null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (array_key_exists('deviceId', get_object_vars($data)) && null !== ($data->deviceId ?? null)) {
            $dataArray['deviceId'] = $data->deviceId;
        }
        if (array_key_exists('exp', get_object_vars($data)) && null !== ($data->exp ?? null)) {
            $dataArray['exp'] = $data->exp->format('000000' === $data->exp->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('linkedPrincipalId', get_object_vars($data)) && null !== ($data->linkedPrincipalId ?? null)) {
            $dataArray['linkedPrincipalId'] = $data->linkedPrincipalId;
        }
        if (array_key_exists('shared', get_object_vars($data)) && null !== ($data->shared ?? null)) {
            $dataArray['shared'] = $data->shared;
        }
        if (array_key_exists('sub', get_object_vars($data)) && null !== ($data->sub ?? null)) {
            $dataArray['sub'] = $data->sub;
        }
        if (array_key_exists('test', get_object_vars($data)) && null !== ($data->test ?? null)) {
            $dataArray['test'] = $data->test;
        }
        if (array_key_exists('workerCode', get_object_vars($data)) && null !== ($data->workerCode ?? null)) {
            $dataArray['workerCode'] = $data->workerCode;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldTokenIntrospectResponse::class => false];
    }
}