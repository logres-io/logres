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
class IngestionTraceStateResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\IngestionTraceStateResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\IngestionTraceStateResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\IngestionTraceStateResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\IngestionTraceStateResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('live', $data) && \is_int($data['live'])) {
            $data['live'] = (bool) $data['live'];
        }
        if (\array_key_exists('$schema', $data) && $data['$schema'] !== null) {
            $object->dollarSchema = $data['$schema'];
        }
        elseif (\array_key_exists('$schema', $data)) {
            $object->dollarSchema = null;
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
        if (\array_key_exists('hardStop', $data) && $data['hardStop'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['hardStop']);
            if (false === $date_1) {
                if (is_string($data['hardStop']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['hardStop'])) {
                    try {
                        $date_1 = new \DateTime($data['hardStop']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['hardStop'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['hardStop'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->hardStop = $date_1;
        }
        elseif (\array_key_exists('hardStop', $data)) {
            $object->hardStop = null;
        }
        if (\array_key_exists('live', $data) && $data['live'] !== null) {
            $object->live = $data['live'];
        }
        elseif (\array_key_exists('live', $data)) {
            $object->live = null;
        }
        if (\array_key_exists('maxWindowSecs', $data) && $data['maxWindowSecs'] !== null) {
            $object->maxWindowSecs = $data['maxWindowSecs'];
        }
        elseif (\array_key_exists('maxWindowSecs', $data)) {
            $object->maxWindowSecs = null;
        }
        if (\array_key_exists('sampleEverySecs', $data) && $data['sampleEverySecs'] !== null) {
            $object->sampleEverySecs = $data['sampleEverySecs'];
        }
        elseif (\array_key_exists('sampleEverySecs', $data)) {
            $object->sampleEverySecs = null;
        }
        if (\array_key_exists('windowId', $data) && $data['windowId'] !== null) {
            $object->windowId = $data['windowId'];
        }
        elseif (\array_key_exists('windowId', $data)) {
            $object->windowId = null;
        }
        if (\array_key_exists('windowSecs', $data) && $data['windowSecs'] !== null) {
            $object->windowSecs = $data['windowSecs'];
        }
        elseif (\array_key_exists('windowSecs', $data)) {
            $object->windowSecs = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('enabledAt', get_object_vars($data))) {
            if (null !== $data->enabledAt) {
                $dataArray['enabledAt'] = $data->enabledAt?->format('000000' === $data->enabledAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
            } else {
                $dataArray['enabledAt'] = null;
            }
        }
        if (array_key_exists('enabledBy', get_object_vars($data))) {
            if (null !== $data->enabledBy) {
                $dataArray['enabledBy'] = $data->enabledBy;
            } else {
                $dataArray['enabledBy'] = null;
            }
        }
        if (array_key_exists('hardStop', get_object_vars($data))) {
            if (null !== $data->hardStop) {
                $dataArray['hardStop'] = $data->hardStop?->format('000000' === $data->hardStop?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
            } else {
                $dataArray['hardStop'] = null;
            }
        }
        if (null !== ($data->live ?? null)) {
            $dataArray['live'] = $data->live;
        }
        if (null !== ($data->maxWindowSecs ?? null)) {
            $dataArray['maxWindowSecs'] = $data->maxWindowSecs;
        }
        if (array_key_exists('sampleEverySecs', get_object_vars($data))) {
            if (null !== $data->sampleEverySecs) {
                $dataArray['sampleEverySecs'] = $data->sampleEverySecs;
            } else {
                $dataArray['sampleEverySecs'] = null;
            }
        }
        if (array_key_exists('windowId', get_object_vars($data))) {
            if (null !== $data->windowId) {
                $dataArray['windowId'] = $data->windowId;
            } else {
                $dataArray['windowId'] = null;
            }
        }
        if (array_key_exists('windowSecs', get_object_vars($data))) {
            if (null !== $data->windowSecs) {
                $dataArray['windowSecs'] = $data->windowSecs;
            } else {
                $dataArray['windowSecs'] = null;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\IngestionTraceStateResponse::class => false];
    }
}