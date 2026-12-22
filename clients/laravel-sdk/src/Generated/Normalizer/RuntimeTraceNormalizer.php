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
class RuntimeTraceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Logres\Generated\Model\RuntimeTrace::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Logres\Generated\Model\RuntimeTrace::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Logres\Generated\Model\RuntimeTrace();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Logres\Generated\Model\RuntimeTrace::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('hardStop', $data) && $data['hardStop'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['hardStop']);
            if (false === $date) {
                if (is_string($data['hardStop']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['hardStop'])) {
                    try {
                        $date = new \DateTime($data['hardStop']);
                    } catch (\Exception) {
                        throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['hardStop'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Logres\Generated\Runtime\Normalizer\InvalidDateException($data['hardStop'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->hardStop = $date;
        }
        elseif (\array_key_exists('hardStop', $data)) {
            $object->hardStop = null;
        }
        if (\array_key_exists('ingestionId', $data) && $data['ingestionId'] !== null) {
            $object->ingestionId = $data['ingestionId'];
        }
        elseif (\array_key_exists('ingestionId', $data)) {
            $object->ingestionId = null;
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
        if (null !== ($data->hardStop ?? null)) {
            $dataArray['hardStop'] = $data->hardStop->format('000000' === $data->hardStop->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (null !== ($data->ingestionId ?? null)) {
            $dataArray['ingestionId'] = $data->ingestionId;
        }
        if (null !== ($data->sampleEverySecs ?? null)) {
            $dataArray['sampleEverySecs'] = $data->sampleEverySecs;
        }
        if (null !== ($data->windowId ?? null)) {
            $dataArray['windowId'] = $data->windowId;
        }
        if (null !== ($data->windowSecs ?? null)) {
            $dataArray['windowSecs'] = $data->windowSecs;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Logres\Generated\Model\RuntimeTrace::class => false];
    }
}