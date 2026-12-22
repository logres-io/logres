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
class FieldSharedWorkerAppResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\FieldSharedWorkerAppResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\FieldSharedWorkerAppResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\FieldSharedWorkerAppResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\FieldSharedWorkerAppResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('appCode', $data) && $data['appCode'] !== null) {
            $object->appCode = $data['appCode'];
        }
        elseif (\array_key_exists('appCode', $data)) {
            $object->appCode = null;
        }
        if (\array_key_exists('appName', $data) && $data['appName'] !== null) {
            $object->appName = $data['appName'];
        }
        elseif (\array_key_exists('appName', $data)) {
            $object->appName = null;
        }
        if (\array_key_exists('applicationId', $data) && $data['applicationId'] !== null) {
            $object->applicationId = $data['applicationId'];
        }
        elseif (\array_key_exists('applicationId', $data)) {
            $object->applicationId = null;
        }
        if (\array_key_exists('clientId', $data) && $data['clientId'] !== null) {
            $object->clientId = $data['clientId'];
        }
        elseif (\array_key_exists('clientId', $data)) {
            $object->clientId = null;
        }
        if (\array_key_exists('decisionRef', $data) && $data['decisionRef'] !== null) {
            $object->decisionRef = $data['decisionRef'];
        }
        elseif (\array_key_exists('decisionRef', $data)) {
            $object->decisionRef = null;
        }
        if (\array_key_exists('enabledAt', $data) && $data['enabledAt'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['enabledAt']);
            if (false === $date) {
                if (is_string($data['enabledAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['enabledAt'])) {
                    try {
                        $date = new \DateTime($data['enabledAt']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['enabledAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['enabledAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->enabledAt = $date;
        }
        elseif (\array_key_exists('enabledAt', $data)) {
            $object->enabledAt = null;
        }
        if (\array_key_exists('enabledBy', $data) && $data['enabledBy'] !== null) {
            $object->enabledBy = $data['enabledBy'];
        }
        elseif (\array_key_exists('enabledBy', $data)) {
            $object->enabledBy = null;
        }
        if (\array_key_exists('reason', $data) && $data['reason'] !== null) {
            $object->reason = $data['reason'];
        }
        elseif (\array_key_exists('reason', $data)) {
            $object->reason = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->appCode ?? null)) {
            $dataArray['appCode'] = $data->appCode;
        }
        if (null !== ($data->appName ?? null)) {
            $dataArray['appName'] = $data->appName;
        }
        if (null !== ($data->applicationId ?? null)) {
            $dataArray['applicationId'] = $data->applicationId;
        }
        if (null !== ($data->clientId ?? null)) {
            $dataArray['clientId'] = $data->clientId;
        }
        if (null !== ($data->decisionRef ?? null)) {
            $dataArray['decisionRef'] = $data->decisionRef;
        }
        if (null !== ($data->enabledAt ?? null)) {
            $dataArray['enabledAt'] = $data->enabledAt->format('000000' === $data->enabledAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->enabledBy ?? null)) {
            $dataArray['enabledBy'] = $data->enabledBy;
        }
        if (array_key_exists('reason', get_object_vars($data)) && null !== ($data->reason ?? null)) {
            $dataArray['reason'] = $data->reason;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\FieldSharedWorkerAppResponse::class => false];
    }
}